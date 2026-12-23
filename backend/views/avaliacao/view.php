<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var common\models\Avaliacao $model */

$this->title = 'Avaliação #' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Avaliações', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="avaliacao-view">

    <p>
        <?= Html::a('Editar', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?php if (Yii::$app->user->can('gerirAvaliacao')): ?>
        <?= Html::a('Apagar', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Tens a certeza que queres apagar esta avaliação?',
                'method' => 'post',
            ],
        ]) ?>
        <?php endif; ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            ['attribute' => 'artigo_id', 'value' => $model->artigo->titulo ?? null],
            ['attribute' => 'user_id', 'value' => $model->user->username ?? null],
            'valor_sugerido',
            'mensagem_utilizador:ntext',
            'resposta_avaliador:ntext',
            ['attribute' => 'estado_avaliacao', 'value' => $model->displayEstadoAvaliacao()],
            ['attribute' => 'created_at', 'format' => ['datetime', 'php:d/m/Y H:i'], 'value' => $model->created_at ?: null],
            ['attribute' => 'updated_at', 'format' => ['datetime', 'php:d/m/Y H:i'], 'value' => $model->updated_at ?: null],
        ],
    ]) ?>

</div>
