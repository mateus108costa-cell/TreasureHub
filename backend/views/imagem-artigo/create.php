<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\Imagem_Artigo $model */

$this->title = 'Criar imagem';
$this->params['breadcrumbs'][] = ['label' => 'Imagens de artigos', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="imagem--artigo-create">

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
