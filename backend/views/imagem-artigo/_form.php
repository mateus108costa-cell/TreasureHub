<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var common\models\Imagem_Artigo $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="imagem--artigo-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'artigo_id')->textInput() ?>

    <?= $form->field($model, 'caminho_ficheiro')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'foto_capa')->textInput() ?>

    <div class="form-group">
        <?= Html::submitButton('Guardar', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
