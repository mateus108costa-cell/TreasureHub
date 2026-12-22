<?php
use yii\helpers\Url;
use yii\helpers\Html;
?>
<header class="main_menu th-navbar">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-12">
                <nav class="navbar navbar-expand-lg navbar-dark p-0">
                    <!-- Logótipo coerente com a imagem da marca -->
                    <a class="navbar-brand" href="<?= Url::to(['site/index']) ?>">
                        <i class="fas fa-gem" style="color: #D4AF37; font-size: 22px;"></i>
                        <span>
                            <span style="color: #FFFFFF;">Treasure</span><span style="color: #2CB1BC;">Hub</span>
                        </span>
                    </a>
                    
                    <button class="navbar-toggler" type="button" data-toggle="collapse"
                        data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                        aria-expanded="false" aria-label="Toggle navigation">
                        <span class="menu_icon"><i class="fas fa-bars" style="color: #D4AF37;"></i></span>
                    </button>

                    <div class="collapse navbar-collapse main-menu-item justify-content-end" id="navbarSupportedContent">
                        <ul class="navbar-nav align-items-center">
                            <li class="nav-item">
                                <a class="nav-link" href="<?= Url::to(['site/index']) ?>">Home</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="<?= Url::to(['site/catalogo']) ?>">Catálogo</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="<?= Url::to(['site/contacto']) ?>">Contacto</a>
                            </li>

                            <?php if (Yii::$app->user->isGuest): ?>
                                <!-- Visitante: vê Login e o botão dourado Registar -->
                                <li class="nav-item">
                                    <a class="nav-link" href="<?= Url::to(['site/login']) ?>">Login</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link th-btn-register" href="<?= Url::to(['site/signup']) ?>">Registar</a>
                                </li>
                            <?php else: ?>
                                <!-- Utilizador autenticado: vê Minha Conta -->
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown_3" role="button"
                                        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="color: #D4AF37 !important;">
                                        <i class="fas fa-user-circle mr-1"></i> <?= Html::encode(Yii::$app->user->identity->username) ?>
                                    </a>
                                    <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdown_3">
                                        <a class="dropdown-item" href="<?= Url::to(['site/perfil']) ?>">Meu Perfil</a>
                                        <a class="dropdown-item" href="<?= Url::to(['carrinho/index']) ?>">Carrinho</a>
                                        <a class="dropdown-item" href="<?= Url::to(['site/tracking']) ?>">Minhas Avaliações / Encomendas</a>
                                        <div class="dropdown-divider" style="border-color: rgba(255,255,255,0.1);"></div>
                                        <?= Html::beginForm(['/site/logout'], 'post', ['class' => 'm-0 p-0']) ?>
                                            <?= Html::submitButton(
                                                'Terminar Sessão',
                                                ['class' => 'dropdown-item', 'style' => 'cursor:pointer; background:none; border:none; width:100%; text-align:left; color: #ff6b6b !important;']
                                            ) ?>
                                        <?= Html::endForm() ?>
                                    </div>
                                </li>
                            <?php endif; ?>
                        </ul>
                    </div>

                    <!-- Ícone do Carrinho -->
                    <div class="hearer_icon d-flex ml-3">
                        <a href="<?= Url::to(['carrinho/index']) ?>" title="Carrinho">
                            <i class="fas fa-shopping-bag"></i>
                        </a>
                    </div>
                </nav>
            </div>
        </div>
    </div>
</header>