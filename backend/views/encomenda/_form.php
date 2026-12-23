<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var common\models\Encomenda $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="encomenda-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'user_id')->textInput() ?>

    <?= $form->field($model, 'data_registo')->textInput() ?>

    <?= $form->field($model, 'valor_total')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'estado')->dropDownList(\common\models\Encomenda::optsEstado()) ?>

    <?= $form->field($model, 'metodo_pagamento')->dropDownList(\common\models\Encomenda::optsMetodoPagamento()) ?>

    <?= $form->field($model, 'codigo_rastreio')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'nome_cliente')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'email_cliente')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'telefone_cliente')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'morada_envio')->textarea(['rows' => 6]) ?>

    <div class="form-group">
        <?= Html::submitButton('Guardar', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
