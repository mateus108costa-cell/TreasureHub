<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var common\models\Avaliacao $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="avaliacao-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'artigo_id')->textInput() ?>

    <?= $form->field($model, 'user_id')->textInput() ?>

    <?= $form->field($model, 'valor_sugerido')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'mensagem_utilizador')->textarea(['rows' => 6]) ?>

    <?= $form->field($model, 'resposta_avaliador')->textarea(['rows' => 6]) ?>

    <?= $form->field($model, 'estado_avaliacao')->dropDownList([ 'pendente' => 'Pendente', 'em_analise' => 'Em analise', 'aceite' => 'Aceite', 'recusado' => 'Recusado', ], ['prompt' => '']) ?>

    <?= $form->field($model, 'created_at')->textInput() ?>

    <?= $form->field($model, 'updated_at')->textInput() ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
