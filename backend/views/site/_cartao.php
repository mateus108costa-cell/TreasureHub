<?php

use yii\helpers\Html;
use yii\helpers\Url;

/** @var string $cor */
/** @var string $icone */
/** @var int|string $valor */
/** @var string $texto */
/** @var array $rota */
?>
<div class="col-lg-3 col-sm-6">
    <div class="small-box bg-<?= $cor ?>">
        <div class="inner">
            <h3><?= Html::encode($valor) ?></h3>
            <p><?= Html::encode($texto) ?></p>
        </div>
        <div class="icon"><i class="fas <?= $icone ?>"></i></div>
        <a href="<?= Url::to($rota) ?>" class="small-box-footer">Ver mais <i class="fas fa-arrow-circle-right"></i></a>
    </div>
</div>
