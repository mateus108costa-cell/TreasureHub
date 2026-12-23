<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\Linha_Encomenda $model */

$this->title = 'Criar linha';
$this->params['breadcrumbs'][] = ['label' => 'Linhas de encomenda', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="linha--encomenda-create">

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
