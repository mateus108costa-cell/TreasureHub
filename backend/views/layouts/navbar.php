<?php
use yii\helpers\Html;
use yii\helpers\Url;
?>
<nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
        </li>
        <li class="nav-item d-none d-sm-inline-block">
            <a href="<?= Url::to(['site/index']) ?>" class="nav-link">Home</a>
        </li>
    </ul>

    <!-- Right navbar links -->
    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">
        <li class="nav-item">
            <a href="<?= Url::to(['/site/logout']) ?>" 
               class="nav-link text-danger" 
               data-method="post">
                <i class="fas fa-sign-out-alt"></i> Logout (<?= Yii::$app->user->identity->username ?>)
            </a>
        </li>
    </ul>
</nav>