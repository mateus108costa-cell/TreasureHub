<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\Imagem_Artigo $model */

$this->title = 'Create Imagem Artigo';
$this->params['breadcrumbs'][] = ['label' => 'Imagem Artigos', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="imagem--artigo-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
