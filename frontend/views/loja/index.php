<?php
/** @var yii\web\View $this */
use yii\helpers\Url;

$this->title = 'TreasureHub - Antiguidades e Colecionismo';
?>

<!-- 1. BANNER PRINCIPAL -->
<section class="th-hero">
    <div class="container">
        <div class="row align-items-center">
            <!-- Coluna Esquerda: Texto -->
            <div class="col-lg-6 col-md-7">
                <span class="th-banner-tag">Cada peça tem uma história</span>
                <h1 class="th-hero-title">Tesouros Únicos<br>&amp; Certificados</h1>
                <p class="th-hero-desc">
                    Explora uma curadoria exclusiva de antiguidades, arte e peças históricas avaliadas pelos nossos especialistas. Compra e vende com total confiança.
                </p>
                <a href="<?= Url::to(['site/catalogo']) ?>" class="th-hero-btn">Explorar Catálogo</a>
            </div>

            <!-- Coluna Direita: Imagem -->
            <div class="col-lg-6 col-md-5 text-center text-lg-right mt-4 mt-md-0">
                <img src="<?= Yii::getAlias('@web') ?>/loja/img/banner_img.png" alt="Peça em Destaque TreasureHub" class="th-hero-img">
            </div>
        </div>
    </div>
</section>
<!-- banner part end-->

<!-- 2. CATEGORIAS EM DESTAQUE -->
<section class="feature_part padding_top" style="padding-bottom: 90px;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="section_tittle text-center">
                    <h2>Categorias em Destaque</h2>
                </div>
            </div>
        </div>
        <div class="row align-items-center justify-content-between">
            <div class="col-lg-7 col-sm-6">
                <div class="single_feature_post_text">
                    <p>Coleção Clássica</p>
                    <h3>Relojoaria Antiga</h3>
                    <a href="<?= Url::to(['site/catalogo']) ?>" class="feature_btn">VER PEÇAS <i class="fas fa-play"></i></a>
                    <img src="<?= Yii::getAlias('@web') ?>/loja/img/feature/feature_1.png" alt="Relojoaria Antiga">
                </div>
            </div>
            <div class="col-lg-5 col-sm-6">
                <div class="single_feature_post_text">
                    <p>Arte &amp; Cerâmica</p>
                    <h3>Porcelanas Raras</h3>
                    <a href="<?= Url::to(['site/catalogo']) ?>" class="feature_btn">VER PEÇAS <i class="fas fa-play"></i></a>
                    <img src="<?= Yii::getAlias('@web') ?>/loja/img/feature/feature_2.png" alt="Porcelanas Raras">
                </div>
            </div>
            <div class="col-lg-5 col-sm-6">
                <div class="single_feature_post_text">
                    <p>Decoração de Época</p>
                    <h3>Iluminação &amp; Latão</h3>
                    <a href="<?= Url::to(['site/catalogo']) ?>" class="feature_btn">VER PEÇAS <i class="fas fa-play"></i></a>
                    <img src="<?= Yii::getAlias('@web') ?>/loja/img/feature/feature_3.png" alt="Iluminação Vintage">
                </div>
            </div>
            <div class="col-lg-7 col-sm-6">
                <div class="single_feature_post_text">
                    <p>História &amp; Raridades</p>
                    <h3>Numismática &amp; Coleções</h3>
                    <a href="<?= Url::to(['site/catalogo']) ?>" class="feature_btn">VER PEÇAS <i class="fas fa-play"></i></a>
                    <img src="<?= Yii::getAlias('@web') ?>/loja/img/feature/feature_4.png" alt="Numismática">
                </div>
            </div>
        </div>
    </div>
</section>
<!-- feature_part end-->