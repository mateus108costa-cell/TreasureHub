<?php

declare(strict_types=1);

/** @var yii\web\View $this */

use yii\helpers\Html;

$this->title = 'Dashboard';
$username = Yii::$app->user->identity?->username;
?>
<div class="site-index">
    <!-- Welcome banner -->
    <!-- Removi o text-white e adicionei classes adequadas para fundo claro -->
    <div class="dashboard-banner bg-white border rounded-4 p-4 p-lg-5 mb-4 shadow-sm">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <!-- Alterado para text-dark para garantir letras escuras -->
                <h1 class="fw-bold mb-2 text-dark">Welcome back, <?= Html::encode($username) ?></h1>
                <!-- Alterado para text-muted para dar tom legível secundário -->
                <p class="text-muted mb-0">
                    This is your administration panel. Manage your application from here.
                </p>
            </div>
            <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                <?= Html::img(
                    Yii::getAlias('@web/images/yii3_full_white_for_dark.svg'),
                    [
                        'alt' => 'Yii Framework',
                        'height' => 48,
                    ],
                ) ?>
            </div>
        </div>
    </div>
</div>