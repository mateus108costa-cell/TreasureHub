<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\Imagem_Artigo $model */

$this->title = 'Editar imagem #' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Imagens de artigos', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Editar';
?>
<div class="imagem--artigo-update">

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
