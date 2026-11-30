<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var backend\models\EncomendaSearch $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="encomenda-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'id') ?>

    <?= $form->field($model, 'user_id') ?>

    <?= $form->field($model, 'data_registo') ?>

    <?= $form->field($model, 'valor_total') ?>

    <?= $form->field($model, 'estado') ?>

    <?php // echo $form->field($model, 'metodo_pagamento') ?>

    <?php // echo $form->field($model, 'codigo_rastreio') ?>

    <?php // echo $form->field($model, 'nome_cliente') ?>

    <?php // echo $form->field($model, 'email_cliente') ?>

    <?php // echo $form->field($model, 'telefone_cliente') ?>

    <?php // echo $form->field($model, 'morada_envio') ?>

    <div class="form-group">
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
