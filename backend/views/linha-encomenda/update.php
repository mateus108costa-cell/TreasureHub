<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\Linha_Encomenda $model */

$this->title = 'Update Linha Encomenda: ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Linha Encomendas', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="linha--encomenda-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
