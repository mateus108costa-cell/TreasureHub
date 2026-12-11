<?php

namespace frontend\controllers;

use yii\web\Controller;
use yii\web\NotFoundHttpException;
use common\models\Artigo;
use common\models\Imagem_artigo;

class DetalheController extends Controller
{
    public function actionIndex($id)
    {
        return $this->actionDetalhe($id);
    }

    public function actionDetalhe($id)
    {
        $produto = Artigo::findOne($id);

        if ($produto === null) {
            throw new NotFoundHttpException('A peça solicitada não foi encontrada.');
        }

        $imagens = Imagem_artigo::find()
            ->where(['artigo_id' => $produto->id])
            ->orderBy(['foto_capa' => SORT_DESC, 'id' => SORT_ASC])
            ->all();

        return $this->render('/loja/detalhe_produto', [
            'produto' => $produto,
            'imagens' => $imagens,
        ]);
    }
}