<?php

use common\models\Artigo;
use common\models\Categoria;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var backend\models\ArtigoSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Artigos';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="artigo-index">

    <p>
        <?= Html::a('Criar artigo', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            [
                'attribute' => 'categoria_id',
                'label' => 'Categoria',
                'filter' => ArrayHelper::map(Categoria::find()->orderBy('nome')->asArray()->all(), 'id', 'nome'),
                'value' => function ($model) {
                    return $model->categoria->nome ?? '-';
                },
            ],
            'titulo',
            ['attribute' => 'preco', 'value' => fn($model) => number_format((float)$model->preco, 2, ',', '.') . ' €'],
            'stock',
            [
                'attribute' => 'estado_venda',
                'filter' => Artigo::optsEstadoVenda(),
                'value' => fn($model) => $model->displayEstadoVenda(),
            ],
                        //'condicao',
            //'origem',
            //'destaque',
                        //'created_at',
            //'updated_at',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, Artigo $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                 }
            ],
        ],
    ]); ?>


</div>
