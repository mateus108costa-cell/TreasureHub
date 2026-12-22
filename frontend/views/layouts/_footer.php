<?php
use yii\helpers\Url;
?>
<footer class="th-footer">
    <div class="container">
        <div class="row justify-content-between">
            <!-- Coluna 1: Marca e Descrição -->
            <div class="col-lg-5 col-md-6 mb-4 mb-lg-0">
                <a href="<?= Url::to(['site/index']) ?>" style="font-size: 24px; font-weight: 800; display: inline-flex; align-items: center; gap: 8px; margin-bottom: 15px;">
                    <i class="fas fa-gem" style="color: #D4AF37;"></i>
                    <span>
                        <span style="color: #FFFFFF;">Treasure</span><span style="color: #2CB1BC;">Hub</span>
                    </span>
                </a>
                <p>
                    Plataforma dedicada a colecionadores de antiguidades, arte e peças históricas. 
                    Avaliação certificada por especialistas e compra direta com total segurança.
                </p>
            </div>

            <!-- Coluna 2: Navegação -->
            <div class="col-lg-3 col-md-3 col-6 mb-4 mb-md-0">
                <h4>Navegação</h4>
                <ul class="list-unstyled">
                    <li><a href="<?= Url::to(['site/index']) ?>">Página Inicial</a></li>
                    <li><a href="<?= Url::to(['site/catalogo']) ?>">Catálogo de Peças</a></li>
                    <li><a href="<?= Url::to(['site/contacto']) ?>">Contactar Especialistas</a></li>
                </ul>
            </div>

            <!-- Coluna 3: Área de Colecionador -->
            <div class="col-lg-3 col-md-3 col-6">
                <h4>Área Pessoal</h4>
                <ul class="list-unstyled">
                    <?php if (Yii::$app->user->isGuest): ?>
                        <li><a href="<?= Url::to(['site/login']) ?>">Iniciar Sessão</a></li>
                        <li><a href="<?= Url::to(['site/signup']) ?>">Criar Conta</a></li>
                    <?php else: ?>
                        <li><a href="<?= Url::to(['carrinho/index']) ?>">O Meu Carrinho</a></li>
                        <li><a href="<?= Url::to(['site/tracking']) ?>">Encomendas e Avaliações</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </div>

    <!-- Barra Inferior de Copyright -->
    <div class="th-footer-bottom">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-left">
                    <span>&copy; <?= date('Y') ?> <strong style="color: #FFFFFF;">TreasureHub</strong>. Todos os direitos reservados.</span>
                </div>
                <div class="col-md-6 text-center text-md-right mt-2 mt-md-0">
                    <span>Projeto em Sistemas de Informação — Grupo PL1</span>
                </div>
            </div>
        </div>
    </div>
</footer>