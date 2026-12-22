<?php
/** @var yii\web\View $this */
/** @var array $itens */
/** @var float $subtotal */

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Carrinho de Compras - TreasureHub';
$itens = $itens ?? [];
$subtotal = (float)($subtotal ?? 0);
?>

<!-- 1. CABEÇALHO DA PÁGINA -->
<section class="th-page-header" style="background-color: #EDE6D6; padding: 45px 0;">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-10">
                <span class="th-banner-tag">A Sua Seleção</span>
                <h1 style="color: #0B192C; font-weight: 800; margin-bottom: 10px;">
                    Carrinho de Compras
                </h1>
                <p class="th-breadcrumb-links mb-0" style="color: #475569;">
                    <a href="<?= Url::to(['site/index']) ?>" style="color: #0B192C; font-weight: 600;">Home</a>
                    <span class="mx-2">/</span>
                    <a href="<?= Url::to(['catalogo/index']) ?>" style="color: #0B192C; font-weight: 600;">Catálogo</a>
                    <span class="mx-2">/</span>
                    <span>Carrinho</span>
                </p>
            </div>
        </div>
    </div>
</section>

<!-- 2. ÁREA DO CARRINHO -->
<section class="py-5" style="background-color: #F6F2E9;">
    <div class="container">

        <?php if (empty($itens)): ?>
            <div style="background: #FFFFFF; border: 1px solid #E5DEC9; border-radius: 12px; padding: 50px 30px; text-align: center; box-shadow: 0 8px 24px rgba(11, 25, 44, 0.05);">
                <h3 style="color: #0B192C; font-weight: 700; margin-bottom: 12px;">O seu carrinho está vazio</h3>
                <p style="color: #64748B; max-width: 460px; margin: 0 auto 25px;">
                    Explore o catálogo e adicione as peças históricas ou de coleção que pretende adquirir.
                </p>
                <a href="<?= Url::to(['catalogo/index']) ?>" class="th-hero-btn" style="text-decoration: none;">
                    Explorar Catálogo
                </a>
            </div>
        <?php else: ?>
            <?= Html::beginForm(['carrinho/index'], 'post') ?>
                <div style="background: #FFFFFF; border: 1px solid #E5DEC9; border-radius: 12px; padding: 25px; box-shadow: 0 8px 24px rgba(11, 25, 44, 0.05);">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead>
                                <tr style="border-bottom: 2px solid #E5DEC9; color: #0B192C;">
                                    <th scope="col">Peça</th>
                                    <th scope="col">Preço Unit.</th>
                                    <th scope="col" style="width: 150px;">Quantidade</th>
                                    <th scope="col">Total</th>
                                    <th scope="col" class="text-right">Ação</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($itens as $item): ?>
                                    <?php
                                    /** @var common\models\Artigo $art */
                                    $art = $item['artigo'];
                                    $qtd = (int)$item['quantidade'];
                                    $maxStock = max(1, (int)($art->stock ?? 1));
                                    $precoUnit = (float)($art->preco ?? 0);
                                    $linhaTotal = (float)$item['subtotal'];

                                    $img = Yii::getAlias('@web') . '/loja/img/feature/feature_1.png';
                                    if (!empty($item['imagem'])) {
                                        $fich = trim($item['imagem']);
                                        $fichLimpo = ltrim($fich, '/');
                                        if (preg_match('#^https?://#i', $fich)) {
                                            $img = $fich;
                                        } elseif (str_starts_with($fichLimpo, 'uploads/') || str_starts_with($fichLimpo, 'loja/')) {
                                            $img = Yii::getAlias('@web') . '/' . $fichLimpo;
                                        } else {
                                            $img = Yii::getAlias('@web') . '/loja/img/feature/' . $fichLimpo;
                                        }
                                    }
                                    ?>
                                    <tr style="border-bottom: 1px solid #F1ECE1;">
                                        <td>
                                            <div class="d-flex align-items-center" style="gap: 15px;">
                                                <a href="<?= Url::to(['detalhe/detalhe', 'id' => $art->id]) ?>"
                                                   style="width: 72px; height: 72px; flex-shrink: 0; border-radius: 8px; border: 1px solid #E5DEC9; background: #FAF8F5; display: flex; align-items: center; justify-content: center; overflow: hidden;">
                                                    <img src="<?= Html::encode($img) ?>"
                                                         alt="<?= Html::encode($art->titulo) ?>"
                                                         style="max-width: 100%; max-height: 100%; object-fit: cover;">
                                                </a>
                                                <div>
                                                    <a href="<?= Url::to(['detalhe/detalhe', 'id' => $art->id]) ?>"
                                                       style="color: #0B192C; font-weight: 700; font-size: 16px; text-decoration: none;">
                                                        <?= Html::encode($art->titulo) ?>
                                                    </a>
                                                    <?php if (!empty($art->origem)): ?>
                                                        <div style="color: #64748B; font-size: 13px;">
                                                            <?= Html::encode($art->origem) ?>
                                                        </div>
                                                    <?php endif; ?>
                                                    <small style="color: #94A3B8;">Stock disp.: <?= $maxStock ?></small>
                                                </div>
                                            </div>
                                        </td>
                                        <td style="color: #0B192C; font-weight: 600;">
                                            <?= number_format($precoUnit, 2, ',', '.') ?> €
                                        </td>
                                        <td>
                                            <input type="number"
                                                   name="qtd[<?= (int)$art->id ?>]"
                                                   value="<?= $qtd ?>"
                                                   min="0"
                                                   max="<?= $maxStock ?>"
                                                   class="form-control th-input"
                                                   style="width: 85px; padding: 8px 10px !important; text-align: center;">
                                        </td>
                                        <td style="color: #B89028; font-weight: 800; font-size: 16px;">
                                            <?= number_format($linhaTotal, 2, ',', '.') ?> €
                                        </td>
                                        <td class="text-right">
                                            <a href="<?= Url::to(['carrinho/index', 'remover' => $art->id]) ?>"
                                               class="btn btn-sm btn-outline-danger"
                                               style="border-radius: 20px; padding: 4px 12px;">
                                                Remover
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex flex-wrap justify-content-between align-items-center mt-4 pt-3" style="border-top: 2px solid #E5DEC9; gap: 15px;">
                        <div class="d-flex flex-wrap" style="gap: 10px;">
                            <button type="submit"
                                    class="th-btn-outline-gold"
                                    style="padding: 10px 22px; cursor: pointer;">
                                Atualizar Quantidades
                            </button>
                            <a href="<?= Url::to(['carrinho/index', 'limpar' => 1]) ?>"
                               class="btn btn-outline-secondary"
                               style="border-radius: 30px; padding: 10px 20px;">
                                Limpar Carrinho
                            </a>
                        </div>

                        <div class="text-right">
                            <div style="color: #64748B; font-size: 14px;">Subtotal Estimado</div>
                            <div style="color: #0B192C; font-weight: 800; font-size: 26px;">
                                <?= number_format($subtotal, 2, ',', '.') ?> €
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex flex-wrap justify-content-between align-items-center mt-4" style="gap: 12px;">
                    <a href="<?= Url::to(['catalogo/index']) ?>"
                       class="th-btn-outline-gold"
                       style="padding: 12px 26px;">
                        Continuar a Explorar
                    </a>

                    <a href="<?= Url::to(['checkout/index']) ?>"
                       class="th-hero-btn"
                       style="text-decoration: none;">
                        Avançar para Checkout
                    </a>
                </div>
            <?= Html::endForm() ?>
        <?php endif; ?>

    </div>
</section>