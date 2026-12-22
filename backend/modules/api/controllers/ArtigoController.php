<?php

namespace backend\modules\api\controllers;

use Yii;
use yii\web\ForbiddenHttpException;
use common\models\Artigo;
use yii\web\NotFoundHttpException;

class ArtigoController extends BaseController
{
    public $modelClass = 'common\models\Artigo';

    public function checkAccess($action, $model = null, $params = [])
    {
        $permissoes = ['create' => 'criarArtigo', 'update' => 'editarArtigo', 'delete' => 'apagarArtigo'];
        if (isset($permissoes[$action]) && !Yii::$app->user->can($permissoes[$action])) {
            throw new ForbiddenHttpException('Não tem permissão para criar ou alterar artigos.');
        }
    }
    public function actionImagens($id)
    {
        $artigo = Artigo::findOne($id);
        if ($artigo === null) {
            throw new NotFoundHttpException('Artigo não encontrado.');
        }
        return $artigo->imagemArtigos;
    }

    // Só os artigos que ainda estão à venda
    public function actionDisponiveis()
    {
        return Artigo::find()->where(['estado_venda' => Artigo::ESTADO_VENDA_DISPONIVEL])->all();
    }
}
