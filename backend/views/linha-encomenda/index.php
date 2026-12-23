<?php

use common\models\Linha_Encomenda;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var backend\models\LinhaEncomendaSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Linhas de encomenda';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="linha--encomenda-index">

    <p>
        <?= Html::a('Criar linha', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            'encomenda_id',
            'artigo_id',
            'preco_unitario',
            'quantidade',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, Linha_Encomenda $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                 }
            ],
        ],
    ]); ?>


</div>
