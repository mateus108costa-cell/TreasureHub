<?php
/** @var yii\web\View $this */
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'O Meu Perfil - TreasureHub';
$user = Yii::$app->user->identity;
$iniciais = strtoupper(substr($user->username, 0, 2));
?>

<!-- 1. CABEÇALHO DA PÁGINA -->
<section class="th-page-header">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <span class="th-banner-tag">Área de Colecionador</span>
                <h1>O Meu Perfil</h1>
                <p class="th-breadcrumb-links">
                    <a href="<?= Url::to(['site/index']) ?>">Home</a>
                    <span>/</span>
                    Meu Perfil
                </p>
            </div>
        </div>
    </div>
</section>

<!-- 2. CONTEÚDO DO PERFIL -->
<section class="th-profile-section">
    <div class="container">
        <div class="row align-items-start">

            <!-- Coluna Esquerda: Resumo da Conta (Azul-Marinho & Dourado) -->
            <div class="col-lg-4 mb-4 mb-lg-0">
                <div class="th-profile-sidebar">
                    <div class="th-profile-avatar">
                        <?= Html::encode($iniciais) ?>
                    </div>
                    <h3 class="th-profile-username"><?= Html::encode($user->username) ?></h3>
                    <p class="th-profile-email"><?= Html::encode($user->email) ?></p>
                    <span class="th-profile-badge">Membro desde <?= date('d/m/Y', $user->created_at) ?></span>

                    <hr class="th-profile-divider">

                    <!-- Atalhos rápidos da Área Pessoal -->
                    <ul class="th-profile-nav">
                        <li class="active">
                            <a href="<?= Url::to(['site/perfil']) ?>">
                                <i class="fas fa-user"></i> Dados Pessoais
                            </a>
                        </li>
                        <li>
                            <a href="<?= Url::to(['carrinho/index']) ?>">
                                <i class="fas fa-shopping-bag"></i> O Meu Carrinho
                            </a>
                        </li>
                        <li>
                            <a href="<?= Url::to(['site/tracking']) ?>">
                                <i class="fas fa-gem"></i> Avaliações &amp; Encomendas
                            </a>
                        </li>
                    </ul>

                    <div class="mt-4">
                        <?= Html::beginForm(['/site/logout'], 'post') ?>
                            <?= Html::submitButton('Terminar Sessão', ['class' => 'th-btn-outline-gold w-100']) ?>
                        <?= Html::endForm() ?>
                    </div>
                </div>
            </div>

            <!-- Coluna Direita: Dados da Conta + Dados de Envio -->
            <div class="col-lg-8">
                <div class="th-contact-card">
                    <h3>Informações da Conta</h3>
                    <p class="th-auth-subtitle">Consulta os teus dados de acesso e completa a tua morada para futuras encomendas.</p>

                    <?= Html::beginForm(['site/perfil'], 'post', ['id' => 'th-profile-form']) ?>
                        <div class="row">
                            <div class="col-md-6 form-group mb-3">
                                <label class="th-form-label">Nome de Utilizador</label>
                                <input type="text" class="form-control th-input" value="<?= Html::encode($user->username) ?>" readonly>
                            </div>
                            <div class="col-md-6 form-group mb-3">
                                <label class="th-form-label">Endereço de E-mail</label>
                                <input type="email" class="form-control th-input" value="<?= Html::encode($user->email) ?>" readonly>
                            </div>
                        </div>

                        <hr style="border-color: #EFEAE0; margin: 24px 0;">

                        <h5 class="th-profile-subheading">Dados de Perfil e Envio</h5>

                        <div class="row">
                            <div class="col-md-6 form-group mb-3">
                                <label for="perfil-nome" class="th-form-label">Nome Completo</label>
                                <input type="text" id="perfil-nome" name="nome" class="form-control th-input" placeholder="Ex.: Leonor Almeida">
                            </div>
                            <div class="col-md-6 form-group mb-3">
                                <label for="perfil-telefone" class="th-form-label">Telefone</label>
                                <input type="text" id="perfil-telefone" name="telefone" class="form-control th-input" placeholder="Ex.: 912 345 678">
                            </div>
                        </div>

                        <div class="form-group mb-4">
                            <label for="perfil-morada" class="th-form-label">Morada de Envio</label>
                            <input type="text" id="perfil-morada" name="morada" class="form-control th-input" placeholder="Rua, número, andar, código postal e cidade">
                        </div>

                        <div class="form-group mb-0">
                            <button type="submit" class="th-btn-primary" style="max-width: 260px;">Guardar Alterações</button>
                        </div>
                    <?= Html::endForm() ?>
                </div>
            </div>

        </div>
    </div>
</section>