<?php

use yii\helpers\Html;

/** @var string $titulo */
/** @var array $linhas nome => total */
/** @var string $cor */
/** @var callable $formato */

$maximo = $linhas ? max($linhas) : 0;
?>
<div class="card card-outline card-<?= $cor ?>">
    <div class="card-header"><h3 class="card-title"><?= Html::encode($titulo) ?></h3></div>
    <div class="card-body">
        <?php if (empty($linhas)): ?>
            <p class="text-muted mb-0">Ainda não há dados.</p>
        <?php endif; ?>

        <?php foreach ($linhas as $nome => $total): ?>
            <div class="mb-3">
                <div class="d-flex justify-content-between">
                    <span><?= Html::encode($nome) ?></span>
                    <strong><?= Html::encode($formato($total)) ?></strong>
                </div>
                <div class="progress progress-sm">
                    <div class="progress-bar bg-<?= $cor ?>" style="width: <?= $maximo > 0 ? round($total / $maximo * 100) : 0 ?>%"></div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
