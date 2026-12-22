<?php

use common\models\Artigo;
use common\models\Categoria;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var common\models\Artigo $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="artigo-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'categoria_id')->dropDownList(
        ArrayHelper::map(Categoria::find()->orderBy('nome')->asArray()->all(), 'id', 'nome'),
        ['prompt' => 'Escolha a categoria']
    )->label('Categoria') ?>

    <?= $form->field($model, 'titulo')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'descricao')->textarea(['rows' => 6]) ?>

    <?= $form->field($model, 'preco')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'stock')->textInput() ?>

    <?= $form->field($model, 'condicao')->dropDownList([ 'Mint / Como Novo' => 'Mint / Como Novo', 'Soberbo / Excelente' => 'Soberbo / Excelente', 'Muito Bom' => 'Muito Bom', 'Bom' => 'Bom', 'Razoável' => 'Razoável', 'Precisa de Restauro' => 'Precisa de Restauro', ], ['prompt' => '']) ?>

    <?= $form->field($model, 'origem')->dropDownList(Artigo::optsOrigem(), ['prompt' => '']) ?>

    <?= $form->field($model, 'destaque')->textInput() ?>

    <?= $form->field($model, 'estado_venda')->dropDownList([ 'disponivel' => 'Disponivel', 'vendido' => 'Vendido', 'em_avaliacao' => 'Em avaliacao', ], ['prompt' => '']) ?>

    <?= $form->field($model, 'created_at')->textInput() ?>

    <?= $form->field($model, 'updated_at')->textInput() ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
