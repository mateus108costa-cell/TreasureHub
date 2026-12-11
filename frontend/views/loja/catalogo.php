<?php
/** @var yii\web\View $this */
/** @var array $produtos */
/** @var array $categorias */
/** @var int $totalGeral */
/** @var array $contagemPorCategoria */
/** @var string|int|null $categoriaAtiva */
/** @var string|null $epocaAtiva */
/** @var string|null $certificacaoAtiva */
/** @var string $ordemAtiva */

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Catálogo - TreasureHub';

$produtos = $produtos ?? [];
$categorias = $categorias ?? [];
$contagemPorCategoria = $contagemPorCategoria ?? [];
$totalGeral = $totalGeral ?? array_sum($contagemPorCategoria);
$categoriaAtiva = $categoriaAtiva ?? Yii::$app->request->get('categoria');
$epocaAtiva = $epocaAtiva ?? Yii::$app->request->get('epoca');
$certificacaoAtiva = $certificacaoAtiva ?? Yii::$app->request->get('certificacao');
$ordemAtiva = $ordemAtiva ?? Yii::$app->request->get('ordem', 'recentes');
$imagensPorArtigo = $imagensPorArtigo ?? [];

// Valores alinhados com o ENUM da coluna `origem` na tabela `artigo`
$epocas = [
    'Antiguidade Clássica' => 'Antiguidade Clássica',
    'Idade Média' => 'Idade Média',
    'Renascimento' => 'Renascimento',
    'Século XX (Vintage)' => 'Século XX (Vintage)',
];

// Valores alinhados com o ENUM da coluna `condicao` na tabela `artigo`
$certificacoes = [
    'Mint / Como Novo' => 'Mint / Como Novo',
    'Soberbo / Excelente' => 'Soberbo / Excelente',
];

// Mapa rápido id_categoria => nome/designação da categoria
$mapaCategorias = [];
foreach ($categorias as $c) {
    $cId = $c->id ?? $c->idcategoria ?? $c->id_categoria ?? null;
    if ($cId !== null) {
        $mapaCategorias[(int)$cId] = $c->nome ?? $c->titulo ?? $c->designacao ?? 'Coleção';
    }
}

// Helper para gerar URL mantendo os restantes filtros ativos
$buildUrl = function (array $overrides = []) use ($categoriaAtiva, $epocaAtiva, $certificacaoAtiva, $ordemAtiva) {
    $params = array_merge([
        'catalogo/index',
        'categoria' => $categoriaAtiva,
        'epoca' => $epocaAtiva,
        'certificacao' => $certificacaoAtiva,
        'ordem' => $ordemAtiva,
    ], $overrides);

    foreach ($params as $key => $val) {
        if ($key !== 0 && ($val === null || $val === '')) {
            unset($params[$key]);
        }
    }

    return Url::to($params);
};
?>

<!-- 1. CABEÇALHO DA PÁGINA -->
<section class="th-page-header">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <span class="th-banner-tag">Coleção Curada</span>
                <h1>Catálogo de Peças</h1>
                <p class="th-breadcrumb-links">
                    <a href="<?= Url::to(['site/index']) ?>">Home</a>
                    <span>/</span>
                    <a href="<?= Url::to(['catalogo/index']) ?>">Catálogo</a>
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
                            <li class="<?= empty($categoriaAtiva) ? 'active' : '' ?>">
                                <a href="<?= $buildUrl(['categoria' => null]) ?>">
                                    Todas as Peças <span>(<?= (int)$totalGeral ?>)</span>
                                </a>
                            </li>
                            <?php foreach ($categorias as $cat): ?>
                                <?php
                                $catId = $cat->id ?? $cat->idcategoria ?? $cat->id_categoria;
                                $isActive = ((string)$categoriaAtiva === (string)$catId);
                                $qtdCat = $contagemPorCategoria[(int)$catId] ?? 0;
                                $catTitulo = $cat->nome ?? $cat->titulo ?? $cat->designacao ?? 'Categoria';
                                ?>
                                <li class="<?= $isActive ? 'active' : '' ?>">
                                    <a href="<?= $buildUrl(['categoria' => $catId]) ?>">
                                        <?= Html::encode($catTitulo) ?>
                                        <span>(<?= (int)$qtdCat ?>)</span>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </aside>

                    <!-- Filtro 2: Época / Período (coluna `origem`) -->
                    <aside class="th-filter-card">
                        <h3 class="th-filter-title">Época</h3>
                        <ul class="th-filter-list">
                            <li class="<?= empty($epocaAtiva) ? 'active' : '' ?>">
                                <a href="<?= $buildUrl(['epoca' => null]) ?>">Todas as Épocas</a>
                            </li>
                            <?php foreach ($epocas as $chave => $label): ?>
                                <li class="<?= ($epocaAtiva === $chave) ? 'active' : '' ?>">
                                    <a href="<?= $buildUrl(['epoca' => $chave]) ?>">
                                        <?= Html::encode($label) ?>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </aside>

                    <!-- Filtro 3: Condição / Certificação (coluna `condicao`) -->
                    <aside class="th-filter-card">
                        <h3 class="th-filter-title">Condição</h3>
                        <ul class="th-filter-list">
                            <li class="<?= empty($certificacaoAtiva) ? 'active' : '' ?>">
                                <a href="<?= $buildUrl(['certificacao' => null]) ?>">Todas</a>
                            </li>
                            <?php foreach ($certificacoes as $chave => $label): ?>
                                <li class="<?= ($certificacaoAtiva === $chave) ? 'active' : '' ?>">
                                    <a href="<?= $buildUrl(['certificacao' => $chave]) ?>">
                                        <?= Html::encode($label) ?>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </aside>

                    <?php if (!empty($categoriaAtiva) || !empty($epocaAtiva) || !empty($certificacaoAtiva)): ?>
                        <div class="mt-3">
                            <a href="<?= Url::to(['catalogo/index']) ?>" class="th-product-btn d-block text-center">
                                Limpar Filtros
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Grelha de Produtos -->
            <div class="col-lg-9">
                <!-- Barra Superior (Contador + Ordenação) -->
                <div class="th-catalog-topbar d-flex flex-wrap justify-content-between align-items-center mb-4">
                    <p class="mb-0 th-catalog-count">
                        <strong><?= count($produtos) ?></strong> <?= count($produtos) === 1 ? 'peça encontrada' : 'peças encontradas' ?>
                    </p>
                    <div class="d-flex align-items-center mt-2 mt-sm-0">
                        <label for="th-sort-select" class="th-sort-label mb-0 mr-2">Ordenar por:</label>
                        <select id="th-sort-select" class="th-sort-select" onchange="if (this.value) window.location.href = this.value;">
                            <option value="<?= $buildUrl(['ordem' => 'recentes']) ?>" <?= ($ordemAtiva ?? 'recentes') === 'recentes' ? 'selected' : '' ?>>
                                Mais recentes
                            </option>
                            <option value="<?= $buildUrl(['ordem' => 'preco_asc']) ?>" <?= ($ordemAtiva ?? '') === 'preco_asc' ? 'selected' : '' ?>>
                                Preço: menor para maior
                            </option>
                            <option value="<?= $buildUrl(['ordem' => 'preco_desc']) ?>" <?= ($ordemAtiva ?? '') === 'preco_desc' ? 'selected' : '' ?>>
                                Preço: maior para menor
                            </option>
                            <option value="<?= $buildUrl(['ordem' => 'nome']) ?>" <?= ($ordemAtiva ?? '') === 'nome' ? 'selected' : '' ?>>
                                Nome (A–Z)
                            </option>
                        </select>
                    </div>
                </div>

                <!-- Cartões de Peças -->
                <div class="row">
                    <?php if (empty($produtos)): ?>
                        <div class="col-12">
                            <div class="alert alert-info mb-0">
                                Não foram encontradas peças com os filtros selecionados.
                            </div>
                        </div>
                    <?php else: ?>
                        <?php foreach ($produtos as $produto): ?>
                            <?php
                            $prodId = $produto->id;
                            $nome = $produto->titulo ?? 'Peça sem nome';
                            $catNome = $mapaCategorias[(int)$produto->categoria_id] ?? 'Coleção';
                            $origem = $produto->origem ?? '';
                            $preco = $produto->preco ?? 0;

                            $img = Yii::getAlias('@web') . '/loja/img/feature/feature_1.png';
                            $ficheiro = $imagensPorArtigo[(int)$produto->id] ?? null;

                            if (!empty($ficheiro)) {
                                $ficheiro = trim($ficheiro);
                                $ficheiroLimpo = ltrim($ficheiro, '/');

                                if (preg_match('#^https?://#i', $ficheiro)) {
                                    $img = $ficheiro;
                                } elseif (str_starts_with($ficheiroLimpo, 'uploads/') || str_starts_with($ficheiroLimpo, 'loja/')) {
                                    $img = Yii::getAlias('@web') . '/' . $ficheiroLimpo;
                                } else {
                                    $img = Yii::getAlias('@web') . '/loja/img/feature/' . $ficheiroLimpo;
                                }
                            }
                            ?>
                            <div class="col-lg-4 col-sm-6 mb-4">
                                <div class="th-product-card">
                                    <a href="<?= Url::to(['catalogo/detalhe', 'id' => $prodId]) ?>" class="th-product-img-box">
                                        <img src="<?= Html::encode($img) ?>" alt="<?= Html::encode($nome) ?>">
                                    </a>
                                    <div class="th-product-body">
                                        <span class="th-product-cat"><?= Html::encode($catNome) ?></span>
                                        <h4 class="th-product-name">
                                            <a href="<?= Url::to(['catalogo/detalhe', 'id' => $prodId]) ?>">
                                                <?= Html::encode($nome) ?>
                                            </a>
                                        </h4>
                                        <?php if (!empty($origem)): ?>
                                            <p class="th-product-origin"><?= Html::encode($origem) ?></p>
                                        <?php endif; ?>
                                        <div class="th-product-footer">
                                            <span class="th-product-price"><?= number_format((float)$preco, 2, ',', '.') ?> €</span>
                                            <a href="<?= Url::to(['catalogo/detalhe', 'id' => $prodId]) ?>" class="th-product-btn">Ver Peça</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>