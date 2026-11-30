<?php
/** @var yii\web\View $this */
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Contacto - TreasureHub';
?>

<!-- 1. CABEÇALHO DA PÁGINA -->
<section class="th-page-header">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <span class="th-banner-tag">Apoio ao Colecionador</span>
                <h1>Fala Connosco</h1>
                <p class="th-breadcrumb-links">
                    <a href="<?= Url::to(['site/index']) ?>">Home</a>
                    <span>/</span>
                    Contacto
                </p>
            </div>
        </div>
    </div>
</section>

<!-- 2. ÁREA DE CONTACTO -->
<section class="th-contact-section">
    <div class="container">
        <div class="row align-items-stretch">
            <!-- Coluna Esquerda: Formulário -->
            <div class="col-lg-7 mb-4 mb-lg-0">
                <div class="th-contact-card">
                    <h3>Envia-nos uma mensagem</h3>
                    <p class="th-auth-subtitle">Tens dúvidas sobre uma peça, uma encomenda ou queres falar com os nossos avaliadores? Preenche o formulário abaixo.</p>

                    <?= Html::beginForm(['site/contacto'], 'post', ['id' => 'th-contact-form']) ?>
                        <div class="row">
                            <div class="col-md-6 form-group mb-3">
                                <label for="contacto-nome" class="th-form-label">Nome</label>
                                <input type="text" id="contacto-nome" name="nome" class="form-control th-input" placeholder="O teu nome" required>
                            </div>
                            <div class="col-md-6 form-group mb-3">
                                <label for="contacto-email" class="th-form-label">E-mail</label>
                                <input type="email" id="contacto-email" name="email" class="form-control th-input" placeholder="exemplo@email.com" required>
                            </div>
                        </div>

                        <div class="form-group mb-3">
                            <label for="contacto-assunto" class="th-form-label">Assunto</label>
                            <select id="contacto-assunto" name="assunto" class="form-control th-input">
                                <option value="geral">Informação Geral</option>
                                <option value="peca">Dúvida sobre uma Peça do Catálogo</option>
                                <option value="avaliacao">Pedido de Avaliação de Antiguidade</option>
                                <option value="encomenda">Apoio a Encomendas</option>
                            </select>
                        </div>

                        <div class="form-group mb-4">
                            <label for="contacto-mensagem" class="th-form-label">Mensagem</label>
                            <textarea id="contacto-mensagem" name="mensagem" rows="5" class="form-control th-input" placeholder="Escreve aqui a tua mensagem ou os detalhes da peça..." required></textarea>
                        </div>

                        <div class="form-group mb-0">
                            <button type="submit" class="th-btn-primary">Enviar Mensagem</button>
                        </div>
                    <?= Html::endForm() ?>
                </div>
            </div>

            <!-- Coluna Direita: Cartão de Informações (Azul-Marinho e Dourado) -->
            <div class="col-lg-5">
                <div class="th-contact-info-card">
                    <div>
                        <span class="th-banner-tag" style="color: #D4AF37;">Atendimento Especializado</span>
                        <h3>Informações de Contacto</h3>
                        <p class="th-contact-info-desc">
                            A nossa equipa de curadores e especialistas responde normalmente num prazo máximo de 24 a 48 horas úteis.
                        </p>

                        <div class="th-contact-item">
                            <div class="th-contact-icon">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div>
                                <h5>Galeria &amp; Sede</h5>
                                <p>Rua das Flores, 24<br>4050-262 Porto, Portugal</p>
                            </div>
                        </div>

                        <div class="th-contact-item">
                            <div class="th-contact-icon">
                                <i class="fas fa-phone-alt"></i>
                            </div>
                            <div>
                                <h5>Telefone</h5>
                                <p>+351 220 123 456<br>Seg. a Sex. &middot; 09h00 às 18h00</p>
                            </div>
                        </div>

                        <div class="th-contact-item mb-0">
                            <div class="th-contact-icon">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div>
                                <h5>E-mail Direto</h5>
                                <p>suporte@treasurehub.pt<br>avaliacoes@treasurehub.pt</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>