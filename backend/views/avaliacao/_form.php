<?php

use common\models\Artigo;
use common\models\Avaliacao;
use common\models\User;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var common\models\Avaliacao $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="avaliacao-form">

    <?php if (!$model->isNewRecord): ?>
        <?= DetailView::widget([
            'model' => $model,
            'attributes' => [
                ['attribute' => 'artigo_id', 'value' => $model->artigo->titulo ?? null],
                ['attribute' => 'user_id', 'value' => $model->user->username ?? null],
                'mensagem_utilizador:ntext',
            ],
        ]) ?>
    <?php endif; ?>

    <?php $form = ActiveForm::begin(); ?>

    <?php if ($model->isNewRecord): ?>
        <?= $form->field($model, 'artigo_id')->dropDownList(
            ArrayHelper::map(Artigo::find()->orderBy('titulo')->asArray()->all(), 'id', 'titulo'),
            ['prompt' => 'Escolha o artigo']
        ) ?>

        <?= $form->field($model, 'user_id')->dropDownList(
            ArrayHelper::map(User::find()->where(['status' => User::STATUS_ACTIVE])->orderBy('username')->asArray()->all(), 'id', 'username'),
            ['prompt' => 'Escolha o utilizador']
        ) ?>

        <?= $form->field($model, 'mensagem_utilizador')->textarea(['rows' => 4]) ?>
    <?php endif; ?>

    <?= $form->field($model, 'valor_sugerido')->textInput(['type' => 'number', 'step' => '0.01', 'min' => 0]) ?>

    <?= $form->field($model, 'resposta_avaliador')->textarea(['rows' => 6]) ?>

    <?= $form->field($model, 'estado_avaliacao')->dropDownList(Avaliacao::optsEstadoAvaliacao()) ?>

    <div class="form-group">
        <?= Html::submitButton('Guardar', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
