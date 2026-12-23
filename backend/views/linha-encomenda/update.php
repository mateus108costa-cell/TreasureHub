<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\Linha_Encomenda $model */

$this->title = 'Editar linha #' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Linhas de encomenda', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Editar';
?>
<div class="linha--encomenda-update">

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
