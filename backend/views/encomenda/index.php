<?php

use common\models\Encomenda;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var backend\models\EncomendaSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Encomendas';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="encomenda-index">

    <p>
        <?= Html::a('Criar encomenda', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            ['attribute' => 'user_id', 'value' => 'user.username'],
            ['attribute' => 'data_registo', 'value' => fn($model) => date('d/m/Y H:i', strtotime($model->data_registo))],
            ['attribute' => 'valor_total', 'value' => fn($model) => number_format((float)$model->valor_total, 2, ',', '.') . ' €'],
            [
                'attribute' => 'estado',
                'filter' => Encomenda::optsEstado(),
                'value' => fn($model) => $model->displayEstado(),
            ],
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, Encomenda $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                 }
            ],
        ],
    ]); ?>


</div>
