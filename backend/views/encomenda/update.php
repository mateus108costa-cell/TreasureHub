<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\Encomenda $model */

$this->title = 'Editar encomenda #' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Encomendas', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Editar';
?>
<div class="encomenda-update">

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
