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

    <?= $form->field($model, 'estado')->dropDownList([ 'pendente' => 'Pendente', 'pago' => 'Pago', 'entregar' => 'Entregar', 'entregue' => 'Entregue', 'cancelado' => 'Cancelado', ], ['prompt' => '']) ?>

    <?= $form->field($model, 'metodo_pagamento')->dropDownList([ 'Referência Multibanco' => 'Referência Multibanco', 'MBWay' => 'MBWay', 'Cartão de Crédito' => 'Cartão de Crédito', 'PayPal' => 'PayPal', 'Transferência Bancária' => 'Transferência Bancária', ], ['prompt' => '']) ?>

    <?= $form->field($model, 'codigo_rastreio')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'nome_cliente')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'email_cliente')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'telefone_cliente')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'morada_envio')->textarea(['rows' => 6]) ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
