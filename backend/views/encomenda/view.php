<?php

use yii\data\ActiveDataProvider;
use yii\grid\GridView;
use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var common\models\Encomenda $model */

$this->title = 'Encomenda #' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Encomendas', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);

$linhas = new ActiveDataProvider([
    'query' => $model->getLinhaEncomendas()->with('artigo'),
    'pagination' => false,
    'sort' => false,
]);

$subtotal = 0;
foreach ($linhas->getModels() as $linha) {
    $subtotal += $linha->preco_unitario * $linha->quantidade;
}
?>
<div class="encomenda-view">

    <p>
        <?= Html::a('Editar', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Apagar', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Tens a certeza que queres apagar esta encomenda?',
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            ['attribute' => 'user_id', 'value' => $model->user->username ?? null],
            ['attribute' => 'data_registo', 'value' => date('d/m/Y H:i', strtotime($model->data_registo))],
            ['attribute' => 'valor_total', 'value' => number_format((float)$model->valor_total, 2, ',', '.') . ' €'],
            ['attribute' => 'estado', 'value' => $model->displayEstado()],
            'metodo_pagamento',
            'codigo_rastreio',
            'nome_cliente',
            'email_cliente:email',
            'telefone_cliente',
            'morada_envio:ntext',
        ],
    ]) ?>

    <h4 class="mt-4">Linhas da encomenda</h4>

    <?= GridView::widget([
        'dataProvider' => $linhas,
        'layout' => '{items}',
        'showFooter' => true,
        'columns' => [
            [
                'label' => 'Artigo',
                'format' => 'raw',
                'value' => fn($linha) => $linha->artigo
                    ? Html::a(Html::encode($linha->artigo->titulo), ['artigo/view', 'id' => $linha->artigo_id])
                    : null,
            ],
            'quantidade',
            [
                'attribute' => 'preco_unitario',
                'value' => fn($linha) => number_format((float)$linha->preco_unitario, 2, ',', '.') . ' €',
                'footer' => '<strong>Subtotal</strong>',
            ],
            [
                'label' => 'Total da linha',
                'value' => fn($linha) => number_format($linha->preco_unitario * $linha->quantidade, 2, ',', '.') . ' €',
                'footer' => '<strong>' . number_format($subtotal, 2, ',', '.') . ' €</strong>',
            ],
        ],
    ]) ?>

</div>
