<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var common\models\Artigo $model */

$this->title = $model->titulo;
$this->params['breadcrumbs'][] = ['label' => 'Artigos', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);

$site = str_replace('backend/web', 'frontend/web', Yii::getAlias('@web'));
?>
<div class="artigo-view">

    <p>
        <?php if (Yii::$app->user->can('editarArtigo')): ?>
            <?= Html::a('Editar', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?php endif; ?>
        <?php if (Yii::$app->user->can('apagarArtigo')): ?>
            <?= Html::a('Apagar', ['delete', 'id' => $model->id], [
                'class' => 'btn btn-danger',
                'data' => [
                    'confirm' => 'Tens a certeza que queres apagar este artigo?',
                    'method' => 'post',
                ],
            ]) ?>
        <?php endif; ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            ['attribute' => 'categoria_id', 'value' => $model->categoria->nome ?? null],
            'titulo',
            'descricao:ntext',
            ['attribute' => 'preco', 'value' => number_format((float)$model->preco, 2, ',', '.') . ' €'],
            'stock',
            'condicao',
            'origem',
            'destaque:boolean',
            ['attribute' => 'estado_venda', 'value' => $model->displayEstadoVenda()],
            ['attribute' => 'created_at', 'format' => ['datetime', 'php:d/m/Y H:i'], 'value' => $model->created_at ?: null],
            ['attribute' => 'updated_at', 'format' => ['datetime', 'php:d/m/Y H:i'], 'value' => $model->updated_at ?: null],
        ],
    ]) ?>

    <h4 class="mt-4">Imagens</h4>

    <div class="row">
        <?php foreach ($model->imagemArtigos as $imagem): ?>
            <?php
            $caminho = ltrim($imagem->caminho_ficheiro, '/');
            if (!preg_match('#^(https?://|uploads/|loja/)#i', $caminho)) {
                $caminho = 'loja/img/feature/' . $caminho;
            }
            $url = preg_match('#^https?://#i', $caminho) ? $caminho : $site . '/' . $caminho;
            ?>
            <div class="col-md-3 mb-3 text-center">
                <?= Html::img($url, ['class' => 'img-thumbnail mb-2', 'alt' => $model->titulo]) ?>
                <?php if (Yii::$app->user->can('editarArtigo')): ?>
                    <?= Html::a('Remover', ['imagem-artigo/delete', 'id' => $imagem->id], [
                        'class' => 'btn btn-sm btn-outline-danger',
                        'data' => ['confirm' => 'Remover esta imagem?', 'method' => 'post'],
                    ]) ?>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
        <?php if (!$model->imagemArtigos): ?>
            <div class="col-12 text-muted">Este artigo ainda não tem imagens.</div>
        <?php endif; ?>
    </div>

</div>
