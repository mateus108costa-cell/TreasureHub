<?php

use common\models\Avaliacao;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var backend\models\AvaliacaoSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Avaliações';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="avaliacao-index">

    <p>
        <?php if (Yii::$app->user->can('gerirAvaliacao')): ?>
            <?= Html::a('Criar avaliação', ['create'], ['class' => 'btn btn-success']) ?>
        <?php endif; ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            ['attribute' => 'artigo_id', 'value' => 'artigo.titulo'],
            ['attribute' => 'user_id', 'value' => 'user.username'],
            'valor_sugerido',
            'mensagem_utilizador:ntext',
            [
                'attribute' => 'estado_avaliacao',
                'filter' => Avaliacao::optsEstadoAvaliacao(),
                'value' => fn($model) => $model->displayEstadoAvaliacao(),
            ],
            [
                'class' => ActionColumn::className(),
                'visibleButtons' => ['delete' => Yii::$app->user->can('gerirAvaliacao')],
                'urlCreator' => function ($action, Avaliacao $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                 }
            ],
        ],
    ]); ?>


</div>
