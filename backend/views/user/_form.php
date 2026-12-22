<?php

use backend\models\UserForm;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var backend\models\UserForm $model */

$novo = $model->getUser()->isNewRecord;
?>

<div class="user-form">

    <?php $form = ActiveForm::begin(['id' => 'user-form']); ?>

    <?= $form->field($model, 'username')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'email')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'password')->passwordInput()
        ->hint($novo ? '' : 'Deixe vazio para manter a password atual.') ?>

    <?= $form->field($model, 'role')->dropDownList(UserForm::optsRole()) ?>

    <?= $form->field($model, 'status')->dropDownList(UserForm::optsStatus()) ?>

    <div class="form-group">
        <?= Html::submitButton('Guardar', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
