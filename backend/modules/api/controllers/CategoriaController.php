<?php

namespace backend\modules\api\controllers;
use common\models\Categoria;
use Yii;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;

class CategoriaController extends BaseController
{
    public $modelClass = 'common\models\Categoria';
    public function checkAccess($action, $model = null, $params = [])
    {
        if (in_array($action, ['create', 'update', 'delete']) && !Yii::$app->user->can('gerirCategoria')) {
            throw new ForbiddenHttpException('Só o administrador pode alterar Categorias.');
        }
    }

    // Todos os artigos de uma categoria
    public function actionArtigos($id)
    {
        $categoria = Categoria::findOne($id);
        if ($categoria === null) {
            throw new NotFoundHttpException('Categoria não encontrada.');
        }
        return $categoria->artigos;
    }
}