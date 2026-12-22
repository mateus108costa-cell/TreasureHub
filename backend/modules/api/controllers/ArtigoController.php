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
        // O admin herda as permissões do avaliador, por isso também passa aqui
        if (in_array($action, ['create', 'update','delete']) && !Yii::$app->user->can('avaliador')) {
            throw new ForbiddenHttpException('Só avaliadores podem criar ou alterar artigos.');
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
