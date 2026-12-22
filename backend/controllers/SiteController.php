<?php

declare(strict_types=1);

namespace backend\controllers;

use common\models\Artigo;
use common\models\Avaliacao;
use common\models\Encomenda;
use common\models\Linha_encomenda;
use common\models\LoginForm;
use common\models\User;
use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\ErrorAction;
use yii\web\Response;

/**
 * Site controller
 */
class SiteController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'actions' => ['login', 'error'],
                        'allow' => true,
                    ],
                    [
                        'actions' => ['logout', 'index'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'logout' => ['post'],
                ],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function actions(): array
    {
        return [
            'error' => [
                'class' => ErrorAction::class,
            ],
        ];
    }

    /**
     * Displays homepage.
     *
     * @return string
     */
    public function actionIndex(): string
    {
        $dados = [];

        if (Yii::$app->user->can('verArtigo')) {
            $dados['artigosDisponiveis'] = Artigo::find()->where(['estado_venda' => Artigo::ESTADO_VENDA_DISPONIVEL])->count();
            $dados['artigosVendidos'] = Artigo::find()->where(['estado_venda' => Artigo::ESTADO_VENDA_VENDIDO])->count();
            $dados['valorEmStock'] = Artigo::find()->where(['estado_venda' => Artigo::ESTADO_VENDA_DISPONIVEL])->sum('preco * stock');
            $dados['artigosPorCategoria'] = Artigo::find()
                ->select(['categoria.nome AS nome', 'COUNT(*) AS total'])
                ->joinWith('categoria', false)
                ->where(['estado_venda' => Artigo::ESTADO_VENDA_DISPONIVEL])
                ->groupBy('categoria.nome')
                ->orderBy(['total' => SORT_DESC])
                ->asArray()
                ->all();
            $dados['ultimosArtigos'] = Artigo::find()->with('categoria')->orderBy(['id' => SORT_DESC])->limit(5)->all();
        }

        if (Yii::$app->user->can('responderAvaliacao')) {
            $contagem = Avaliacao::find()
                ->select(['COUNT(*)', 'estado_avaliacao'])
                ->groupBy('estado_avaliacao')
                ->indexBy('estado_avaliacao')
                ->column();
            $dados['avaliacoesPorEstado'] = $contagem;
            $dados['avaliacoesPorResponder'] = Avaliacao::find()
                ->with(['artigo', 'user'])
                ->where(['estado_avaliacao' => [Avaliacao::ESTADO_AVALIACAO_PENDENTE, Avaliacao::ESTADO_AVALIACAO_EM_ANALISE]])
                ->orderBy(['id' => SORT_ASC])
                ->limit(5)
                ->all();
        }

        if (Yii::$app->user->can('gerirEncomenda')) {
            $naoCanceladas = ['<>', 'estado', Encomenda::ESTADO_CANCELADO];
            $dados['valorEncomendas'] = Encomenda::find()->where($naoCanceladas)->sum('valor_total');
            $dados['totalEncomendas'] = Encomenda::find()->count();
            $dados['encomendasPorEstado'] = Encomenda::find()
                ->select(['COUNT(*)', 'estado'])
                ->groupBy('estado')
                ->indexBy('estado')
                ->column();
            $dados['vendasPorCategoria'] = Linha_encomenda::find()
                ->select(['categoria.nome AS nome', 'SUM(linha_encomenda.preco_unitario * linha_encomenda.quantidade) AS total'])
                ->innerJoin('encomenda', 'encomenda.id = linha_encomenda.encomenda_id')
                ->innerJoin('artigo', 'artigo.id = linha_encomenda.artigo_id')
                ->innerJoin('categoria', 'categoria.id = artigo.categoria_id')
                ->where(['<>', 'encomenda.estado', Encomenda::ESTADO_CANCELADO])
                ->groupBy('categoria.nome')
                ->orderBy(['total' => SORT_DESC])
                ->asArray()
                ->all();
            $dados['ultimasEncomendas'] = Encomenda::find()->orderBy(['id' => SORT_DESC])->limit(5)->all();
        }

        if (Yii::$app->user->can('gerirUtilizador')) {
            $dados['totalUtilizadores'] = User::find()->where(['<>', 'status', User::STATUS_DELETED])->count();
        }

        return $this->render('index', ['dados' => $dados]);
    }

    /**
     * Login action.
     *
     * @return string|Response
     */
    public function actionLogin(): string|Response
    {
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $this->layout = 'blank';

        $model = new LoginForm();
        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            return $this->goBack();
        }

        $model->password = '';

        return $this->render('login', [
            'model' => $model,
        ]);
    }

    /**
     * Logout action.
     *
     * @return Response
     */
    public function actionLogout(): Response
    {
        Yii::$app->user->logout();

        return $this->goHome();
    }
}
