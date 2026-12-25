<?php

namespace backend\modules\api\controllers;
use common\models\Avaliacao;
use Yii;
use yii\data\ActiveDataProvider;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;

class AvaliacaoController extends BaseController
{
    public $modelClass = 'common\models\Avaliacao';
    public function actions()
    {
        $actions = parent::actions();
        // Alterar só se faz no backoffice. Criar e apagar têm regras próprias, mais abaixo
        unset($actions['create'], $actions['update'], $actions['delete']);
        $actions['index']['prepareDataProvider'] = [$this, 'prepararLista'];
        return $actions;
    }

    // O avaliador e o admin veem todas as avaliações, os outros só as suas
    public function prepararLista()
    {
        $query = Avaliacao::find();
        if (!Yii::$app->user->can('responderAvaliacao')) {
            $query->andWhere(['user_id' => Yii::$app->user->id]);
        }
        return new ActiveDataProvider(['query' => $query]);
    }

    public function checkAccess($action, $model = null, $params = [])
    {
        if (Yii::$app->user->can('responderAvaliacao')) {
            return;
        }
        if ($model !== null && $model->user_id != Yii::$app->user->id) {
            throw new ForbiddenHttpException('Esta avaliação não é tua.');
        }
    }
    // O cliente só apaga as suas avaliações, e só se estiverem pendentes ou recusadas
    public function actionDelete($id)
    {
        $avaliacao = Avaliacao::findOne($id);
        if ($avaliacao === null) {
            throw new NotFoundHttpException('Avaliação não encontrada.');
        }
        if ($avaliacao->user_id != Yii::$app->user->id) {
            throw new ForbiddenHttpException('Esta avaliação não é tua.');
        }
        if (!$avaliacao->isEstadoAvaliacaoPendente() && !$avaliacao->isEstadoAvaliacaoRecusado()) {
            throw new ForbiddenHttpException('Só podes apagar avaliações pendentes ou recusadas.');
        }

        $avaliacao->delete();
        Yii::$app->response->statusCode = 204;
    }

    public function actionCreate()
    {
        if (!Yii::$app->user->can('pedirAvaliacao')) {
            throw new ForbiddenHttpException('Não tem permissão para pedir avaliações.');
        }

        $avaliacao = new Avaliacao();
        $avaliacao->load(Yii::$app->request->post(), '');
        $avaliacao->user_id = Yii::$app->user->id;
        $avaliacao->estado_avaliacao = Avaliacao::ESTADO_AVALIACAO_PENDENTE;
        $avaliacao->resposta_avaliador = null;
    
        if ($avaliacao->save()) {
            Yii::$app->response->statusCode = 201;
        }
        return $avaliacao;
    }
}
