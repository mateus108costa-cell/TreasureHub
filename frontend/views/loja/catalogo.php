<?php
/** @var yii\web\View $this */
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Catálogo - TreasureHub';
?>

<!-- 1. CABEÇALHO DA PÁGINA (Sem a cadeira azul do Aranoz) -->
<section class="th-page-header">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <span class="th-banner-tag">Coleção Curada</span>
                <h1>Catálogo de Peças</h1>
                <p class="th-breadcrumb-links">
                    <a href="<?= Url::to(['site/index']) ?>">Home</a>
                    <span>/</span>
                    Catálogo
                </p>
            </div>
        </div>
    </div>
</section>

<!-- 2. ÁREA PRINCIPAL DO CATÁLOGO -->
<section class="th-catalog-section">
    <div class="container">
        <div class="row">
            <!-- Sidebar com Filtros -->
            <div class="col-lg-3 mb-4 mb-lg-0">
                <div class="th-sidebar">
                    <!-- Filtro 1: Categorias -->
                    <aside class="th-filter-card">
                        <h3 class="th-filter-title">Categorias</h3>
                        <ul class="th-filter-list">
                            <li class="active"><a href="#">Todas as Peças <span>(5)</span></a></li>
                            <li><a href="#">Relojoaria Antiga <span>(1)</span></a></li>
                            <li><a href="#">Porcelanas Raras <span>(1)</span></a></li>
                            <li><a href="#">Iluminação &amp; Latão <span>(1)</span></a></li>
                            <li><a href="#">Numismática &amp; Coleções <span>(1)</span></a></li>
                            <li><a href="#">Instrumentos &amp; Som <span>(1)</span></a></li>
                        </ul>
                    </aside>

                    <!-- Filtro 2: Época / Período -->
                    <aside class="th-filter-card">
                        <h3 class="th-filter-title">Época</h3>
                        <ul class="th-filter-list">
                            <li><a href="#">Século XIX</a></li>
                            <li><a href="#">Início do Séc. XX (1900–1940)</a></li>
                            <li><a href="#">Vintage (1950–1980)</a></li>
                        </ul>
                    </aside>

                    <!-- Filtro 3: Estado -->
                    <aside class="th-filter-card">
                        <h3 class="th-filter-title">Certificação</h3>
                        <ul class="th-filter-list">
                            <li><a href="#">Avaliado por Especialistas</a></li>
                            <li><a href="#">Peça Única</a></li>
                            <li><a href="#">Estado Original</a></li>
                        </ul>
                    </aside>
                </div>
            </div>

            <!-- Grelha de Produtos -->
            <div class="col-lg-9">
                <!-- Barra Superior (Contador + Ordenação) -->
                <div class="th-catalog-topbar d-flex flex-wrap justify-content-between align-items-center mb-4">
                    <p class="mb-0 th-catalog-count">
                        <strong>5</strong> peças encontradas
                    </p>
                    <div class="d-flex align-items-center mt-2 mt-sm-0">
                        <label for="th-sort-select" class="th-sort-label mb-0 mr-2">Ordenar por:</label>
                        <select id="th-sort-select" class="th-sort-select">
                            <option value="recentes">Mais recentes</option>
                            <option value="preco_asc">Preço: menor para maior</option>
                            <option value="preco_desc">Preço: maior para menor</option>
                            <option value="nome">Nome (A–Z)</option>
                        </select>
                    </div>
                </div>

                <!-- Cartões de Peças -->
                <div class="row">
                    <!-- Peça 1 -->
                    <div class="col-lg-4 col-sm-6 mb-4">
                        <div class="th-product-card">
                            <a href="<?= Url::to(['site/detalhe_produto']) ?>" class="th-product-img-box">
                                <img src="<?= Yii::getAlias('@web') ?>/loja/img/feature/feature_1.png" alt="Relógio de Bolso em Prata">
                            </a>
                            <div class="th-product-body">
                                <span class="th-product-cat">Relojoaria Antiga</span>
                                <h4 class="th-product-name">
                                    <a href="<?= Url::to(['site/detalhe_produto']) ?>">Relógio de Bolso em Prata</a>
                                </h4>
                                <p class="th-product-origin">Suíça &middot; c. 1910</p>
                                <div class="th-product-footer">
                                    <span class="th-product-price">120,00 €</span>
                                    <a href="<?= Url::to(['site/detalhe_produto']) ?>" class="th-product-btn">Ver Peça</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Peça 2 -->
                    <div class="col-lg-4 col-sm-6 mb-4">
                        <div class="th-product-card">
                            <a href="<?= Url::to(['site/detalhe_produto']) ?>" class="th-product-img-box">
                                <img src="<?= Yii::getAlias('@web') ?>/loja/img/feature/feature_2.png" alt="Jarra de Porcelana Dourada">
                            </a>
                            <div class="th-product-body">
                                <span class="th-product-cat">Porcelanas Raras</span>
                                <h4 class="th-product-name">
                                    <a href="<?= Url::to(['site/detalhe_produto']) ?>">Jarra de Porcelana Dourada</a>
                                </h4>
                                <p class="th-product-origin">França &middot; c. 1890</p>
                                <div class="th-product-footer">
                                    <span class="th-product-price">185,00 €</span>
                                    <a href="<?= Url::to(['site/detalhe_produto']) ?>" class="th-product-btn">Ver Peça</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Peça 3 -->
                    <div class="col-lg-4 col-sm-6 mb-4">
                        <div class="th-product-card">
                            <a href="<?= Url::to(['site/detalhe_produto']) ?>" class="th-product-img-box">
                                <img src="<?= Yii::getAlias('@web') ?>/loja/img/feature/feature_3.png" alt="Candeeiro de Mesa Tiffany">
                            </a>
                            <div class="th-product-body">
                                <span class="th-product-cat">Iluminação &amp; Latão</span>
                                <h4 class="th-product-name">
                                    <a href="<?= Url::to(['site/detalhe_produto']) ?>">Candeeiro de Mesa Tiffany</a>
                                </h4>
                                <p class="th-product-origin">Portugal &middot; c. 1930</p>
                                <div class="th-product-footer">
                                    <span class="th-product-price">145,00 €</span>
                                    <a href="<?= Url::to(['site/detalhe_produto']) ?>" class="th-product-btn">Ver Peça</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Peça 4 -->
                    <div class="col-lg-4 col-sm-6 mb-4">
                        <div class="th-product-card">
                            <a href="<?= Url::to(['site/detalhe_produto']) ?>" class="th-product-img-box">
                                <img src="<?= Yii::getAlias('@web') ?>/loja/img/feature/feature_4.png" alt="Álbum de Numismática">
                            </a>
                            <div class="th-product-body">
                                <span class="th-product-cat">Numismática &amp; Coleções</span>
                                <h4 class="th-product-name">
                                    <a href="<?= Url::to(['site/detalhe_produto']) ?>">Coleção de Moedas Históricas</a>
                                </h4>
                                <p class="th-product-origin">Europa &middot; Séc. XIX–XX</p>
                                <div class="th-product-footer">
                                    <span class="th-product-price">95,00 €</span>
                                    <a href="<?= Url::to(['site/detalhe_produto']) ?>" class="th-product-btn">Ver Peça</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Peça 5 -->
                    <div class="col-lg-4 col-sm-6 mb-4">
                        <div class="th-product-card">
                            <a href="<?= Url::to(['site/detalhe_produto']) ?>" class="th-product-img-box">
                                <img src="<?= Yii::getAlias('@web') ?>/loja/img/banner_img.png" alt="Gramofone Clássico em Latão">
                            </a>
                            <div class="th-product-body">
                                <span class="th-product-cat">Instrumentos &amp; Som</span>
                                <h4 class="th-product-name">
                                    <a href="<?= Url::to(['site/detalhe_produto']) ?>">Gramofone Clássico em Latão</a>
                                </h4>
                                <p class="th-product-origin">Reino Unido &middot; c. 1920</p>
                                <div class="th-product-footer">
                                    <span class="th-product-price">290,00 €</span>
                                    <a href="<?= Url::to(['site/detalhe_produto']) ?>" class="th-product-btn">Ver Peça</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>