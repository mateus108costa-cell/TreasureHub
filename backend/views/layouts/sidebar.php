<?php
use yii\helpers\Url;
?>
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="<?= Url::to(['site/index']) ?>" class="brand-link">
        <span class="brand-text font-weight-light font-weight-bold">TreasureHub Admin</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                
                <?php if (Yii::$app->user->can('acederBackoffice')): ?>
                    <!-- Home -->
                    <li class="nav-item">
                        <a href="<?= Url::to(['site/index']) ?>" class="nav-link">
                            <i class="nav-icon fas fa-home"></i>
                            <p>Início</p>
                        </a>
                    </li>
                <?php endif; ?>
                <?php if (Yii::$app->user->can('gerirUtilizador')): ?>
                    <!-- Gestão de Utilizadores -->
                    <li class="nav-item">
                        <a href="<?= Url::to(['user/index']) ?>" class="nav-link">
                            <i class="nav-icon fas fa-users"></i>
                            <p>Utilizadores</p>
                        </a>
                    </li>
                <?php endif; ?>
                <?php if (Yii::$app->user->can('verCategoria')): ?>
                    <!-- Categorias -->
                    <li class="nav-item">
                        <a href="<?= Url::to(['categoria/index']) ?>" class="nav-link">
                            <i class="nav-icon fas fa-tags"></i>
                            <p>Categorias</p>
                        </a>
                    </li>
                <?php endif; ?>
                <?php if (Yii::$app->user->can('verArtigo')): ?>
                    <!-- Artigos -->
                    <li class="nav-item">
                        <a href="<?= Url::to(['artigo/index']) ?>" class="nav-link">
                            <i class="nav-icon fas fa-box"></i>
                            <p>Artigos</p>
                        </a>
                    </li>
                <?php endif; ?>
                <?php if (Yii::$app->user->can('responderAvaliacao')): ?>
                    <!-- Avaliações -->
                    <li class="nav-item">
                        <a href="<?= Url::to(['avaliacao/index']) ?>" class="nav-link">
                            <i class="nav-icon fas fa-star"></i>
                            <p>Avaliações</p>
                        </a>
                    </li>
                <?php endif; ?>
                <?php if (Yii::$app->user->can('gerirEncomenda')): ?>
                    <!-- Encomendas -->
                    <li class="nav-item">
                        <a href="<?= Url::to(['encomenda/index']) ?>" class="nav-link">
                            <i class="nav-icon fas fa-shopping-cart"></i>
                            <p>Encomendas</p>
                        </a>
                    </li>
                <?php endif; ?>

            </ul>
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>