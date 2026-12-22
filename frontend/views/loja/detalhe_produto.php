<?php
/** @var yii\web\View $this */
/** @var common\models\Artigo $produto */
/** @var common\models\Imagem_artigo[] $imagens */
/** @var common\models\Artigo[] $relacionados */

use yii\helpers\Html;
use yii\helpers\Url;

$imagens = $imagens ?? [];
$relacionados = $relacionados ?? [];

$nome = $produto->titulo ?? 'Peça de Coleção';
$this->title = $nome . ' - TreasureHub';

$catNome = $produto->categoria->nome
    ?? $produto->categoria->titulo
    ?? $produto->categoria->designacao
    ?? 'Coleção Curada';

// Preparar lista de URLs de imagens (com fallback se ainda não existirem registos)
$listaUrls = [];
foreach ($imagens as $imgReg) {
    if (!empty($imgReg->caminho_ficheiro)) {
        $ficheiro = trim($imgReg->caminho_ficheiro);
        $ficheiroLimpo = ltrim($ficheiro, '/');

        if (preg_match('#^https?://#i', $ficheiro)) {
            $listaUrls[] = $ficheiro;
        } elseif (str_starts_with($ficheiroLimpo, 'uploads/') || str_starts_with($ficheiroLimpo, 'loja/')) {
            $listaUrls[] = Yii::getAlias('@web') . '/' . $ficheiroLimpo;
        } else {
            $listaUrls[] = Yii::getAlias('@web') . '/loja/img/feature/' . $ficheiroLimpo;
        }
    }
}

if (empty($listaUrls)) {
    $listaUrls[] = Yii::getAlias('@web') . '/loja/img/feature/feature_1.png';
}

$imgPrincipal = $listaUrls[0];
$disponivel = (($produto->estado_venda ?? 'disponivel') === 'disponivel') && ((int)($produto->stock ?? 1) > 0);
?>

<!-- 1. CABEÇALHO / BREADCRUMB -->
<section class="th-page-header" style="background-color: #EDE6D6; padding: 45px 0;">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-10">
                <span class="th-banner-tag"><?= Html::encode($catNome) ?></span>
                <h1 style="color: #0B192C; font-weight: 800; margin-bottom: 10px;">
                    <?= Html::encode($nome) ?>
                </h1>
                <p class="th-breadcrumb-links mb-0" style="color: #475569;">
                    <a href="<?= Url::to(['site/index']) ?>" style="color: #0B192C; font-weight: 600;">Home</a>
                    <span class="mx-2">/</span>
                    <a href="<?= Url::to(['catalogo/index']) ?>" style="color: #0B192C; font-weight: 600;">Catálogo</a>
                    <?php if (!empty($produto->categoria_id)): ?>
                        <span class="mx-2">/</span>
                        <a href="<?= Url::to(['catalogo/index', 'categoria' => $produto->categoria_id]) ?>" style="color: #0B192C; font-weight: 600;">
                            <?= Html::encode($catNome) ?>
                        </a>
                    <?php endif; ?>
                    <span class="mx-2">/</span>
                    <span><?= Html::encode($nome) ?></span>
                </p>
            </div>
        </div>
    </div>
</section>

<!-- 2. DETALHE PRINCIPAL DA PEÇA -->
<section class="py-5" style="background-color: #F6F2E9;">
    <div class="container">
        <div class="row">
            <!-- Coluna Esquerda: Galeria de Fotografias -->
            <div class="col-lg-6 mb-4 mb-lg-0">
                <div style="background: #FFFFFF; border: 1px solid #E5DEC9; border-radius: 12px; padding: 20px; box-shadow: 0 8px 24px rgba(11, 25, 44, 0.05);">
                    <div style="width: 100%; height: 430px; display: flex; align-items: center; justify-content: center; overflow: hidden; border-radius: 8px; background-color: #FAF8F5;">
                        <img id="th-main-product-img"
                             src="<?= Html::encode($imgPrincipal) ?>"
                             alt="<?= Html::encode($nome) ?>"
                             style="max-width: 100%; max-height: 100%; object-fit: contain;">
                    </div>

                    <?php if (count($listaUrls) > 1): ?>
                        <div class="d-flex flex-wrap mt-3" style="gap: 10px;">
                            <?php foreach ($listaUrls as $idx => $urlThumb): ?>
                                <button type="button"
                                        onclick="document.getElementById('th-main-product-img').src = this.dataset.src;"
                                        data-src="<?= Html::encode($urlThumb) ?>"
                                        style="width: 76px; height: 76px; padding: 4px; border-radius: 8px; border: 2px solid <?= $idx === 0 ? '#D4AF37' : '#E5DEC9' ?>; background: #FFFFFF; cursor: pointer; overflow: hidden;">
                                    <img src="<?= Html::encode($urlThumb) ?>"
                                         alt="Vista <?= $idx + 1 ?>"
                                         style="width: 100%; height: 100%; object-fit: cover; border-radius: 4px;">
                                </button>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Coluna Direita: Ficha Técnica, Preço e Compra -->
            <div class="col-lg-6">
                <div style="background: #FFFFFF; border: 1px solid #E5DEC9; border-radius: 12px; padding: 35px; box-shadow: 0 8px 24px rgba(11, 25, 44, 0.05); height: 100%;">
                    <div class="d-flex flex-wrap justify-content-between align-items-center mb-2">
                        <span class="th-banner-tag mb-0"><?= Html::encode($catNome) ?></span>
                        <?php if ($disponivel): ?>
                            <span style="background: rgba(212, 175, 55, 0.16); color: #8A6914; font-weight: 700; font-size: 12px; padding: 5px 12px; border-radius: 20px; text-transform: uppercase;">
                                Disponível
                            </span>
                        <?php else: ?>
                            <span style="background: #FEE2E2; color: #991B1B; font-weight: 700; font-size: 12px; padding: 5px 12px; border-radius: 20px; text-transform: uppercase;">
                                Indisponível / Vendido
                            </span>
                        <?php endif; ?>
                    </div>

                    <h2 style="color: #0B192C; font-weight: 800; font-size: 30px; margin-bottom: 12px;">
                        <?= Html::encode($nome) ?>
                    </h2>

                    <div class="mb-4" style="font-size: 28px; font-weight: 800; color: #B89028;">
                        <?= number_format((float)($produto->preco ?? 0), 2, ',', '.') ?> €
                    </div>

                    <!-- Especificações da Peça -->
                    <div class="mb-4 p-3" style="background-color: #FAF8F5; border: 1px solid #EAE4D7; border-radius: 8px;">
                        <div class="row">
                            <div class="col-sm-6 mb-2">
                                <small style="color: #64748B; display: block; text-transform: uppercase; font-weight: 700; font-size: 11px;">Período / Origem</small>
                                <strong style="color: #0B192C;"><?= Html::encode($produto->origem ?: 'Não especificado') ?></strong>
                            </div>
                            <div class="col-sm-6 mb-2">
                                <small style="color: #64748B; display: block; text-transform: uppercase; font-weight: 700; font-size: 11px;">Estado / Condição</small>
                                <strong style="color: #0B192C;"><?= Html::encode($produto->condicao ?: 'Avaliado') ?></strong>
                            </div>
                            <div class="col-sm-6 mb-2 mb-sm-0">
                                <small style="color: #64748B; display: block; text-transform: uppercase; font-weight: 700; font-size: 11px;">Categoria</small>
                                <strong style="color: #0B192C;"><?= Html::encode($catNome) ?></strong>
                            </div>
                            <div class="col-sm-6">
                                <small style="color: #64748B; display: block; text-transform: uppercase; font-weight: 700; font-size: 11px;">Stock</small>
                                <strong style="color: #0B192C;"><?= (int)($produto->stock ?? 0) ?> unidade(s)</strong>
                            </div>
                        </div>
                    </div>

                    <!-- Descrição / História Técnica -->
                    <div class="mb-4">
                        <h5 style="color: #0B192C; font-weight: 700; margin-bottom: 8px;">História &amp; Descrição Técnica</h5>
                        <p style="color: #475569; line-height: 1.75; margin-bottom: 0;">
                            <?= !empty($produto->descricao)
                                ? nl2br(Html::encode($produto->descricao))
                                : 'Peça autenticada e selecionada pela equipa de avaliadores da TreasureHub.' ?>
                        </p>
                    </div>

                    <!-- Botões de Ação -->
                    <div class="d-flex flex-wrap align-items-center" style="gap: 12px;">
                        <?php if ($disponivel): ?>
                            <a href="<?= Url::to(['carrinho/index', 'adicionar' => $produto->id]) ?>"
                               class="th-hero-btn"
                               style="text-decoration: none; letter-spacing: 0.8px;">
                                Adicionar ao Carrinho
                            </a>
                        <?php else: ?>
                            <button type="button"
                                    disabled
                                    style="background-color: #94A3B8; color: #FFFFFF; padding: 15px 32px; border-radius: 30px; border: none; font-weight: 700; text-transform: uppercase; font-size: 14px; cursor: not-allowed;">
                                Peça Indisponível
                            </button>
                        <?php endif; ?>

                        <a href="<?= Url::to(['catalogo/index']) ?>"
                           class="th-btn-outline-gold"
                           style="padding: 13px 26px;">
                            Voltar ao Catálogo
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>