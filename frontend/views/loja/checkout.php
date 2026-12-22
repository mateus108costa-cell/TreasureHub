<?php
/** @var yii\web\View $this */
/** @var array $itens */
/** @var float $subtotal */
/** @var float $envio */
/** @var float $total */
/** @var array $dados */

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Finalizar Compra - TreasureHub';
$itens = $itens ?? [];
$subtotal = (float)($subtotal ?? 0);
$envio = (float)($envio ?? 0);
$total = (float)($total ?? 0);
$dados = $dados ?? [];
?>
<?php
$paises = [
    'Afeganistão', 'África do Sul', 'Albânia', 'Alemanha', 'Andorra', 'Angola',
    'Antígua e Barbuda', 'Arábia Saudita', 'Argélia', 'Argentina', 'Arménia',
    'Austrália', 'Áustria', 'Azerbaijão', 'Bahamas', 'Bangladexe', 'Barbados',
    'Barém', 'Bélgica', 'Belize', 'Benim', 'Bielorrússia', 'Bolívia',
    'Bósnia e Herzegovina', 'Botsuana', 'Brasil', 'Brunei', 'Bulgária',
    'Burquina Faso', 'Burundi', 'Butão', 'Cabo Verde', 'Camarões', 'Camboja',
    'Canadá', 'Catar', 'Cazaquistão', 'Chade', 'Chile', 'China', 'Chipre',
    'Colômbia', 'Comores', 'Congo', 'Coreia do Norte', 'Coreia do Sul',
    'Costa do Marfim', 'Costa Rica', 'Croácia', 'Cuba', 'Dinamarca', 'Djibuti',
    'Dominica', 'Egito', 'El Salvador', 'Emirados Árabes Unidos', 'Equador',
    'Eritreia', 'Eslováquia', 'Eslovénia', 'Espanha', 'Essuatíni',
    'Estados Unidos', 'Estónia', 'Etiópia', 'Fiji', 'Filipinas', 'Finlândia',
    'França', 'Gabão', 'Gâmbia', 'Gana', 'Geórgia', 'Granada', 'Grécia',
    'Guatemala', 'Guiana', 'Guiné', 'Guiné Equatorial', 'Guiné-Bissau', 'Haiti',
    'Honduras', 'Hungria', 'Iémen', 'Ilhas Marshall', 'Ilhas Salomão', 'Índia',
    'Indonésia', 'Irão', 'Iraque', 'Irlanda', 'Islândia', 'Israel', 'Itália',
    'Jamaica', 'Japão', 'Jordânia', 'Kiribati', 'Kuwait', 'Laos', 'Lesoto',
    'Letónia', 'Líbano', 'Libéria', 'Líbia', 'Listenstaine', 'Lituânia',
    'Luxemburgo', 'Macedónia do Norte', 'Madagáscar', 'Malásia', 'Malawi',
    'Maldivas', 'Mali', 'Malta', 'Marrocos', 'Maurícia', 'Mauritânia',
    'México', 'Micronésia', 'Moçambique', 'Moldávia', 'Mónaco', 'Mongólia',
    'Montenegro', 'Namíbia', 'Nauru', 'Nepal', 'Nicarágua', 'Níger', 'Nigéria',
    'Noruega', 'Nova Zelândia', 'Omã', 'Países Baixos', 'Palau', 'Panamá',
    'Papua-Nova Guiné', 'Paquistão', 'Paraguai', 'Peru', 'Polónia', 'Portugal',
    'Quénia', 'Quirguistão', 'Reino Unido', 'República Centro-Africana',
    'República Checa', 'República Democrática do Congo', 'República Dominicana',
    'Roménia', 'Ruanda', 'Rússia', 'Samoa', 'San Marino', 'Santa Lúcia',
    'São Cristóvão e Neves', 'São Tomé e Príncipe', 'São Vicente e Granadinas',
    'Seicheles', 'Senegal', 'Serra Leoa', 'Sérvia', 'Singapura', 'Síria',
    'Somália', 'Sri Lanka', 'Sudão', 'Sudão do Sul', 'Suécia', 'Suíça',
    'Suriname', 'Tailândia', 'Tajiquistão', 'Tanzânia', 'Timor-Leste', 'Togo',
    'Tonga', 'Trindade e Tobago', 'Tunísia', 'Turquemenistão', 'Turquia',
    'Tuvalu', 'Ucrânia', 'Uganda', 'Uruguai', 'Uzbequistão', 'Vanuatu',
    'Vaticano', 'Venezuela', 'Vietname', 'Zâmbia', 'Zimbabué',
];
$paisSelecionado = $dados['pais'] ?? 'Portugal';
?>

<!-- 1. CABEÇALHO DA PÁGINA -->
<section class="th-page-header" style="background-color: #EDE6D6; padding: 45px 0;">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-10">
                <span class="th-banner-tag">Conclusão do Pedido</span>
                <h1 style="color: #0B192C; font-weight: 800; margin-bottom: 10px;">
                    Checkout
                </h1>
                <p class="th-breadcrumb-links mb-0" style="color: #475569;">
                    <a href="<?= Url::to(['site/index']) ?>" style="color: #0B192C; font-weight: 600;">Home</a>
                    <span class="mx-2">/</span>
                    <a href="<?= Url::to(['carrinho/index']) ?>" style="color: #0B192C; font-weight: 600;">Carrinho</a>
                    <span class="mx-2">/</span>
                    <span>Checkout</span>
                </p>
            </div>
        </div>
    </div>
</section>

<!-- 2. ÁREA DE CHECKOUT -->
<section class="py-5" style="background-color: #F6F2E9;">
    <div class="container">

        <?php if (Yii::$app->user->isGuest): ?>
            <div class="mb-4 p-3" style="background: #FFFFFF; border: 1px solid #E5DEC9; border-radius: 10px; display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 10px;">
                <span style="color: #0B192C;">Já tem conta na TreasureHub?</span>
                <a href="<?= Url::to(['site/login']) ?>" class="th-btn-outline-gold" style="padding: 8px 20px;">
                    Iniciar Sessão
                </a>
            </div>
        <?php endif; ?>

        <?= Html::beginForm(['checkout/index'], 'post') ?>
            <div class="row">
                <!-- Coluna Esquerda: Dados de Entrega e Pagamento -->
                <div class="col-lg-7 mb-4 mb-lg-0">
                    <div style="background: #FFFFFF; border: 1px solid #E5DEC9; border-radius: 12px; padding: 30px; box-shadow: 0 8px 24px rgba(11, 25, 44, 0.05);">
                        <h3 style="color: #0B192C; font-weight: 700; margin-bottom: 20px;">Dados de Faturação e Envio</h3>

                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label class="form-label" style="color: #0B192C; font-weight: 600;">Nome Completo *</label>
                                <input type="text"
                                       name="Checkout[nome_completo]"
                                       value="<?= Html::encode($dados['nome_completo'] ?? '') ?>"
                                       class="form-control th-input"
                                       placeholder="Ex.: João Silva"
                                       required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label" style="color: #0B192C; font-weight: 600;">Email *</label>
                                <input type="email"
                                       name="Checkout[email]"
                                       value="<?= Html::encode($dados['email'] ?? '') ?>"
                                       class="form-control th-input"
                                       placeholder="exemplo@email.com"
                                       required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label" style="color: #0B192C; font-weight: 600;">Telefone</label>
                                <input type="text"
                                       name="Checkout[telefone]"
                                       value="<?= Html::encode($dados['telefone'] ?? '') ?>"
                                       class="form-control th-input"
                                       placeholder="+351 900 000 000">
                            </div>

                            <div class="col-md-12 mb-3">
                                <label class="form-label" style="color: #0B192C; font-weight: 600;">Morada *</label>
                                <input type="text"
                                       name="Checkout[morada]"
                                       value="<?= Html::encode($dados['morada'] ?? '') ?>"
                                       class="form-control th-input"
                                       placeholder="Rua, número, andar"
                                       required>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label" style="color: #0B192C; font-weight: 600;">Código Postal</label>
                                <input type="text"
                                       name="Checkout[codigo_postal]"
                                       value="<?= Html::encode($dados['codigo_postal'] ?? '') ?>"
                                       class="form-control th-input"
                                       placeholder="1000-001">
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label" style="color: #0B192C; font-weight: 600;">Cidade *</label>
                                <input type="text"
                                       name="Checkout[cidade]"
                                       value="<?= Html::encode($dados['cidade'] ?? '') ?>"
                                       class="form-control th-input"
                                       placeholder="Lisboa"
                                       required>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label" style="color: #0B192C; font-weight: 600;">País</label>
                                <select name="Checkout[pais]" class="form-control th-input">
                                    <?php foreach ($paises as $pais): ?>
                                        <option value="<?= Html::encode($pais) ?>" <?= $paisSelecionado === $pais ? 'selected' : '' ?>>
                                            <?= Html::encode($pais) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="col-md-12 mb-3">
                                <label class="form-label" style="color: #0B192C; font-weight: 600;">Notas do Pedido</label>
                                <textarea name="Checkout[notas]"
                                          rows="3"
                                          class="form-control th-input"
                                          placeholder="Instruções especiais de entrega ou embalagem (opcional)"><?= Html::encode($dados['notas'] ?? '') ?></textarea>
                            </div>
                        </div>

                        <hr style="border-color: #E5DEC9; margin: 24px 0;">

                        <h4 style="color: #0B192C; font-weight: 700; margin-bottom: 14px;">Método de Pagamento</h4>

                        <?php $met = $dados['metodo_pagamento'] ?? 'Transferência Bancária'; ?>

                        <div class="mb-2 p-3" style="background: #FAF8F5; border: 1px solid #EAE4D7; border-radius: 8px;">
                            <label class="mb-0" style="cursor: pointer; color: #0B192C; font-weight: 600;">
                                <input type="radio" name="Checkout[metodo_pagamento]" value="Transferência Bancária" <?= $met === 'Transferência Bancária' ? 'checked' : '' ?>>
                                Transferência Bancária
                            </label>
                        </div>

                        <div class="mb-2 p-3" style="background: #FAF8F5; border: 1px solid #EAE4D7; border-radius: 8px;">
                            <label class="mb-0" style="cursor: pointer; color: #0B192C; font-weight: 600;">
                                <input type="radio" name="Checkout[metodo_pagamento]" value="MBWay" <?= $met === 'MBWay' ? 'checked' : '' ?>>
                                MBWay
                            </label>
                        </div>

                        <div class="mb-2 p-3" style="background: #FAF8F5; border: 1px solid #EAE4D7; border-radius: 8px;">
                            <label class="mb-0" style="cursor: pointer; color: #0B192C; font-weight: 600;">
                                <input type="radio" name="Checkout[metodo_pagamento]" value="Referência Multibanco" <?= $met === 'Referência Multibanco' ? 'checked' : '' ?>>
                                Referência Multibanco
                            </label>
                        </div>

                        <div class="p-3" style="background: #FAF8F5; border: 1px solid #EAE4D7; border-radius: 8px;">
                            <label class="mb-0" style="cursor: pointer; color: #0B192C; font-weight: 600;">
                                <input type="radio" name="Checkout[metodo_pagamento]" value="PayPal" <?= $met === 'PayPal' ? 'checked' : '' ?>>
                                PayPal
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Coluna Direita: Resumo da Encomenda -->
                <div class="col-lg-5">
                    <div style="background: #FFFFFF; border: 1px solid #E5DEC9; border-radius: 12px; padding: 30px; box-shadow: 0 8px 24px rgba(11, 25, 44, 0.05);">
                        <h3 style="color: #0B192C; font-weight: 700; margin-bottom: 20px;">Resumo do Pedido</h3>

                        <div class="mb-3">
                            <?php foreach ($itens as $item): ?>
                                <?php
                                $art = $item['artigo'];
                                $qtd = (int)$item['quantidade'];
                                $linhaTotal = (float)$item['subtotal'];
                                ?>
                                <div class="d-flex justify-content-between align-items-start py-2" style="border-bottom: 1px solid #F1ECE1;">
                                    <div class="pr-2">
                                        <div style="color: #0B192C; font-weight: 600;">
                                            <?= Html::encode($art->titulo) ?>
                                        </div>
                                        <small style="color: #64748B;">Qtd.: <?= $qtd ?></small>
                                    </div>
                                    <strong style="color: #0B192C; white-space: nowrap;">
                                        <?= number_format($linhaTotal, 2, ',', '.') ?> €
                                    </strong>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <div class="py-2 d-flex justify-content-between" style="color: #475569;">
                            <span>Subtotal</span>
                            <strong><?= number_format($subtotal, 2, ',', '.') ?> €</strong>
                        </div>

                        <div class="py-2 d-flex justify-content-between" style="color: #475569; border-bottom: 1px solid #E5DEC9;">
                            <span>Envio Segurado</span>
                            <strong><?= $envio <= 0 ? 'Grátis' : number_format($envio, 2, ',', '.') . ' €' ?></strong>
                        </div>

                        <div class="py-3 d-flex justify-content-between align-items-center">
                            <span style="color: #0B192C; font-weight: 800; font-size: 18px;">Total</span>
                            <span style="color: #B89028; font-weight: 800; font-size: 24px;">
                                <?= number_format($total, 2, ',', '.') ?> €
                            </span>
                        </div>

                        <div class="mb-3 mt-2">
                            <label class="mb-0" style="cursor: pointer; color: #475569; font-size: 13px;">
                                <input type="checkbox" name="Checkout[termos]" value="1" required>
                                Aceito os <a href="#" style="color: #0B192C; font-weight: 600;">termos e condições</a> da TreasureHub.
                            </label>
                        </div>

                        <button type="submit" class="th-hero-btn w-100" style="border: none; cursor: pointer;">
                            Confirmar Encomenda
                        </button>

                        <div class="text-center mt-3">
                            <a href="<?= Url::to(['carrinho/index']) ?>" style="color: #64748B; font-size: 13px;">
                                ← Voltar ao Carrinho
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?= Html::endForm() ?>

    </div>
</section>