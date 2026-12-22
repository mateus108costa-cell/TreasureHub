<?php

/** @var yii\web\View $this */
/** @var array $dados */

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Painel';
$user = Yii::$app->user;
$admin = $user->can('gerirEncomenda');

$euros = function ($valor) {
    return number_format((float) $valor, 2, ',', '.') . ' €';
};

// cartão grande com um número (small-box do AdminLTE)
$cartao = function ($cor, $icone, $valor, $texto, $rota) {
    return $this->render('_cartao', compact('cor', 'icone', 'valor', 'texto', 'rota'));
};

$avaliacoes = $dados['avaliacoesPorEstado'] ?? [];
$porResponder = ($avaliacoes['pendente'] ?? 0) + ($avaliacoes['em_analise'] ?? 0);
?>
<div class="site-index">

    <p class="text-muted">
        Olá, <strong><?= Html::encode($user->identity->username) ?></strong>.
        <?= $admin ? 'Este é o resumo da loja.' : 'Este é o resumo dos artigos e das avaliações.' ?>
    </p>

    <div class="row">
        <?php if ($admin): ?>
            <?= $cartao('success', 'fa-euro-sign', $euros($dados['valorEncomendas']), 'Valor das encomendas', ['encomenda/index']) ?>
            <?= $cartao('info', 'fa-shopping-cart', (int) $dados['totalEncomendas'], 'Encomendas', ['encomenda/index']) ?>
            <?= $cartao('warning', 'fa-box', (int) $dados['artigosDisponiveis'], 'Artigos à venda', ['artigo/index']) ?>
            <?= $cartao('danger', 'fa-users', (int) $dados['totalUtilizadores'], 'Utilizadores', ['user/index']) ?>
        <?php else: ?>
            <?= $cartao('danger', 'fa-hourglass-half', $porResponder, 'Avaliações por responder', ['avaliacao/index']) ?>
            <?= $cartao('success', 'fa-check', (int) ($avaliacoes['aceite'] ?? 0), 'Avaliações aceites', ['avaliacao/index']) ?>
            <?= $cartao('warning', 'fa-box', (int) $dados['artigosDisponiveis'], 'Artigos à venda', ['artigo/index']) ?>
            <?= $cartao('info', 'fa-tags', (int) $dados['artigosVendidos'], 'Artigos vendidos', ['artigo/index']) ?>
        <?php endif; ?>
    </div>

    <?php if ($admin): ?>
        <div class="row">
            <div class="col-lg-6">
                <?= $this->render('_barras', [
                    'titulo' => 'Vendas por categoria',
                    'linhas' => array_column($dados['vendasPorCategoria'], 'total', 'nome'),
                    'cor' => 'success',
                    'formato' => $euros,
                ]) ?>
            </div>
            <div class="col-lg-6">
                <?= $this->render('_barras', [
                    'titulo' => 'Encomendas por estado',
                    'linhas' => array_combine(array_map('ucfirst', array_keys($dados['encomendasPorEstado'])), $dados['encomendasPorEstado']),
                    'cor' => 'info',
                    'formato' => 'intval',
                ]) ?>
            </div>
        </div>

        <div class="card card-outline card-success">
            <div class="card-header"><h3 class="card-title">Últimas encomendas</h3></div>
            <div class="card-body table-responsive p-0">
                <table class="table table-hover mb-0">
                    <thead><tr><th>N.º</th><th>Cliente</th><th>Data</th><th>Estado</th><th class="text-right">Total</th></tr></thead>
                    <tbody>
                    <?php foreach ($dados['ultimasEncomendas'] as $encomenda): ?>
                        <tr>
                            <td><?= Html::a('#' . $encomenda->id, ['encomenda/view', 'id' => $encomenda->id]) ?></td>
                            <td><?= Html::encode($encomenda->nome_cliente ?: '-') ?></td>
                            <td><?= Yii::$app->formatter->asDate($encomenda->data_registo, 'php:d/m/Y') ?></td>
                            <td><span class="badge badge-secondary"><?= Html::encode(ucfirst($encomenda->estado)) ?></span></td>
                            <td class="text-right"><?= $euros($encomenda->valor_total) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>

    <div class="row">
        <div class="col-lg-6">
            <?= $this->render('_barras', [
                'titulo' => 'Artigos à venda por categoria',
                'linhas' => array_column($dados['artigosPorCategoria'], 'total', 'nome'),
                'cor' => 'warning',
                'formato' => 'intval',
            ]) ?>
        </div>
        <div class="col-lg-6">
            <div class="card card-outline card-warning">
                <div class="card-header">
                    <h3 class="card-title">Últimos artigos</h3>
                    <span class="float-right text-muted">Em stock: <?= $euros($dados['valorEmStock']) ?></span>
                </div>
                <ul class="list-group list-group-flush">
                    <?php foreach ($dados['ultimosArtigos'] as $artigo): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <?= Html::a(Html::encode($artigo->titulo), ['artigo/view', 'id' => $artigo->id]) ?>
                                <div class="small text-muted"><?= Html::encode($artigo->categoria->nome ?? '-') ?></div>
                            </div>
                            <strong class="text-nowrap ml-2"><?= $euros($artigo->preco) ?></strong>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </div>

    <div class="card card-outline card-danger">
        <div class="card-header">
            <h3 class="card-title">Avaliações por responder (<?= (int) $porResponder ?>)</h3>
            <a class="float-right" href="<?= Url::to(['avaliacao/index']) ?>">Ver todas</a>
        </div>
        <div class="card-body table-responsive p-0">
            <?php if (empty($dados['avaliacoesPorResponder'])): ?>
                <p class="text-muted p-3 mb-0">Não há avaliações por responder.</p>
            <?php else: ?>
                <table class="table table-hover mb-0">
                    <thead><tr><th>Artigo</th><th>Cliente</th><th>Valor sugerido</th><th></th></tr></thead>
                    <tbody>
                    <?php foreach ($dados['avaliacoesPorResponder'] as $avaliacao): ?>
                        <tr>
                            <td><?= Html::encode($avaliacao->artigo->titulo ?? '-') ?></td>
                            <td><?= Html::encode($avaliacao->user->username ?? '-') ?></td>
                            <td><?= $avaliacao->valor_sugerido === null ? '-' : $euros($avaliacao->valor_sugerido) ?></td>
                            <td class="text-right">
                                <?= Html::a('Responder', ['avaliacao/update', 'id' => $avaliacao->id], ['class' => 'btn btn-sm btn-danger']) ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>

</div>
