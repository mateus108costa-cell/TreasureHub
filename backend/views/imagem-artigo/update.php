<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\Imagem_Artigo $model */

$this->title = 'Update Imagem Artigo: ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Imagem Artigos', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="imagem--artigo-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
