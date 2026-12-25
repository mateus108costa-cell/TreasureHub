<?php

use common\models\Artigo;
use common\models\Categoria;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var common\models\Artigo $model */
/** @var backend\models\UploadImagens $upload */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="artigo-form">

    <?php $form = ActiveForm::begin(['id' => 'artigo-form', 'options' => ['enctype' => 'multipart/form-data']]); ?>

    <?= $form->field($model, 'categoria_id')->dropDownList(
        ArrayHelper::map(Categoria::find()->orderBy('nome')->asArray()->all(), 'id', 'nome'),
        ['prompt' => 'Escolha a categoria']
    ) ?>

    <?= $form->field($model, 'titulo')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'descricao')->textarea(['rows' => 6]) ?>

    <?= $form->field($model, 'preco')->textInput(['type' => 'number', 'step' => '0.01', 'min' => 0]) ?>

    <?= $form->field($model, 'stock')->textInput(['type' => 'number', 'min' => 0]) ?>

    <?= $form->field($model, 'condicao')->dropDownList(Artigo::optsCondicao()) ?>

    <?= $form->field($model, 'origem')->dropDownList(Artigo::optsOrigem()) ?>

    <?= $form->field($model, 'estado_venda')->dropDownList(Artigo::optsEstadoVenda()) ?>

    <?= $form->field($model, 'destaque')->checkbox() ?>

    <?= $form->field($upload, 'ficheiros[]')->fileInput(['multiple' => true, 'accept' => 'image/png,image/jpeg,image/webp'])
        ->hint('Até 5 imagens (PNG, JPG ou WEBP) com o máximo de 5 MB cada.') ?>

    <div class="form-group">
        <?= Html::submitButton('Guardar', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
