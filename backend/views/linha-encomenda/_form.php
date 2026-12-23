<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var common\models\Linha_Encomenda $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="linha--encomenda-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'encomenda_id')->textInput() ?>

    <?= $form->field($model, 'artigo_id')->textInput() ?>

    <?= $form->field($model, 'preco_unitario')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'quantidade')->textInput() ?>

    <div class="form-group">
        <?= Html::submitButton('Guardar', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
