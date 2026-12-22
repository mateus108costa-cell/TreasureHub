<?php

namespace frontend\controllers;

use Yii;
use yii\web\Controller;
use yii\filters\AccessControl;
use common\models\Artigo;
use common\models\Imagem_artigo;
use common\models\Encomenda;
use common\models\Linha_encomenda;

class CheckoutController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        // Só quem tem sessão iniciada e a permissão de comprar
                        'allow' => true,
                        'roles' => ['comprar'],
                    ],
                ],
            ],
        ];
    }

    public function actionIndex()
    {
        $session = Yii::$app->session;
        $session->open();

        $carrinho = $session->get('th_carrinho', []);
        if (!is_array($carrinho) || empty($carrinho)) {
            Yii::$app->session->setFlash('info', 'O seu carrinho está vazio. Adicione peças antes de avançar para o checkout.');
            return $this->redirect(['carrinho/index']);
        }

        $ids = array_keys($carrinho);
        $artigos = Artigo::find()->where(['id' => $ids])->all();

        $todasImagens = Imagem_artigo::find()
            ->where(['artigo_id' => $ids])
            ->orderBy(['foto_capa' => SORT_DESC, 'id' => SORT_ASC])
            ->all();

        $imgsPorArtigo = [];
        foreach ($todasImagens as $imgReg) {
            $aId = (int)$imgReg->artigo_id;
            if (!isset($imgsPorArtigo[$aId]) && !empty($imgReg->caminho_ficheiro)) {
                $imgsPorArtigo[$aId] = $imgReg->caminho_ficheiro;
            }
        }

        $itens = [];
        $subtotal = 0.0;

        foreach ($artigos as $art) {
            $idInt = (int)$art->id;
            $stockDisp = (int)($art->stock ?? 0);
            if (($art->estado_venda ?? '') !== 'disponivel' || $stockDisp <= 0) {
                continue;
            }

            $qtd = min((int)($carrinho[$idInt] ?? 1), $stockDisp);
            $precoUnit = (float)($art->preco ?? 0);
            $linhaTotal = $precoUnit * $qtd;
            $subtotal += $linhaTotal;

            $itens[] = [
                'artigo' => $art,
                'quantidade' => $qtd,
                'subtotal' => $linhaTotal,
                'imagem' => $imgsPorArtigo[$idInt] ?? null,
            ];
        }

        if (empty($itens)) {
            Yii::$app->session->setFlash('error', 'As peças no carrinho já não estão disponíveis.');
            return $this->redirect(['carrinho/index']);
        }

        $envio = $subtotal >= 250 ? 0.0 : 15.0;
        $total = $subtotal + $envio;

        $dadosForm = [
            'nome_completo' => Yii::$app->user->isGuest ? '' : (string)(Yii::$app->user->identity->username ?? ''),
            'email' => Yii::$app->user->isGuest ? '' : (string)(Yii::$app->user->identity->email ?? ''),
            'telefone' => '',
            'morada' => '',
            'codigo_postal' => '',
            'cidade' => '',
            'pais' => 'Portugal',
            'metodo_pagamento' => Encomenda::METODO_PAGAMENTO_TRANSFERENCIA_BANCARIA,
            'notas' => '',
        ];

        if (Yii::$app->request->isPost) {
            $post = Yii::$app->request->post('Checkout', []);
            foreach ($dadosForm as $k => $v) {
                if (isset($post[$k])) {
                    $dadosForm[$k] = trim((string)$post[$k]);
                }
            }
            $aceitouTermos = !empty($post['termos']);

            // Garante que o método de pagamento pertence ao ENUM válido do model Encomenda
            $metodosValidos = array_keys(Encomenda::optsMetodoPagamento());
            if (!in_array($dadosForm['metodo_pagamento'], $metodosValidos, true)) {
                $dadosForm['metodo_pagamento'] = Encomenda::METODO_PAGAMENTO_TRANSFERENCIA_BANCARIA;
            }

            if (empty($dadosForm['nome_completo']) || empty($dadosForm['email']) || empty($dadosForm['morada']) || empty($dadosForm['cidade'])) {
                Yii::$app->session->setFlash('error', 'Preencha os campos obrigatórios de faturação e entrega (Nome, Email, Morada e Cidade).');
            } elseif (!$aceitouTermos) {
                Yii::$app->session->setFlash('error', 'Tem de aceitar os termos e condições para concluir o pedido.');
            } else {
                $moradaCompleta = $dadosForm['morada'];
                if (!empty($dadosForm['codigo_postal']) || !empty($dadosForm['cidade'])) {
                    $moradaCompleta .= ' — ' . trim($dadosForm['codigo_postal'] . ' ' . $dadosForm['cidade']);
                }
                if (!empty($dadosForm['pais'])) {
                    $moradaCompleta .= ' (' . $dadosForm['pais'] . ')';
                }

                $transaction = Yii::$app->db->beginTransaction();
                try {
                    $encomenda = new Encomenda();
                    $encomenda->user_id = Yii::$app->user->isGuest ? null : (int)Yii::$app->user->id;
                    $encomenda->data_registo = date('Y-m-d H:i:s');
                    $encomenda->valor_total = round($total, 2);
                    $encomenda->estado = Encomenda::ESTADO_PENDENTE;
                    $encomenda->metodo_pagamento = $dadosForm['metodo_pagamento'];
                    $encomenda->nome_cliente = $dadosForm['nome_completo'];
                    $encomenda->email_cliente = $dadosForm['email'];
                    $encomenda->telefone_cliente = $dadosForm['telefone'] !== '' ? $dadosForm['telefone'] : null;
                    $encomenda->morada_envio = $moradaCompleta;

                    if (!$encomenda->save()) {
                        throw new \Exception('Erro ao guardar encomenda: ' . json_encode($encomenda->getErrors()));
                    }

                    foreach ($itens as $item) {
                        /** @var Artigo $art */
                        $art = Artigo::findOne((int)$item['artigo']->id);
                        $qtd = (int)$item['quantidade'];

                        if (!$art || ($art->estado_venda ?? '') !== 'disponivel' || (int)($art->stock ?? 0) < $qtd) {
                            throw new \Exception('Stock insuficiente para a peça: ' . ($item['artigo']->titulo ?? 'Artigo'));
                        }

                        $linha = new Linha_encomenda();
                        $linha->encomenda_id = (int)$encomenda->id;
                        $linha->artigo_id = (int)$art->id;
                        $linha->preco_unitario = (float)($art->preco ?? 0);
                        $linha->quantidade = $qtd;

                        if (!$linha->save()) {
                            throw new \Exception('Erro ao guardar linha de encomenda: ' . json_encode($linha->getErrors()));
                        }

                        $novoStock = (int)$art->stock - $qtd;
                        $art->stock = $novoStock;
                        if ($novoStock <= 0) {
                            $art->estado_venda = 'vendido';
                        }

                        if (!$art->save(false, ['stock', 'estado_venda'])) {
                            throw new \Exception('Erro ao atualizar stock do artigo #' . $art->id);
                        }
                    }

                    $transaction->commit();

                    $session->remove('th_carrinho');
                    Yii::$app->session->setFlash('success', 'Encomenda #' . $encomenda->id . ' registada com sucesso!');
                    return $this->redirect(['catalogo/index']);
                } catch (\Throwable $e) {
                    $transaction->rollBack();
                    Yii::$app->session->setFlash('error', 'Não foi possível concluir a encomenda: ' . $e->getMessage());
                }
            }
        }

        return $this->render('/loja/checkout', [
            'itens' => $itens,
            'subtotal' => $subtotal,
            'envio' => $envio,
            'total' => $total,
            'dados' => $dadosForm,
        ]);
    }
}