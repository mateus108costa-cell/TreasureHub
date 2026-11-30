<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\Linha_Encomenda $model */

$this->title = 'Create Linha Encomenda';
$this->params['breadcrumbs'][] = ['label' => 'Linha Encomendas', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="linha--encomenda-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
