<?php

namespace frontend\controllers;

use Yii;
use yii\web\Controller;
use common\models\Artigo;
use common\models\Imagem_artigo;

class CarrinhoController extends Controller
{
    public function actionIndex($adicionar = null, $remover = null, $limpar = null)
    {
        $session = Yii::$app->session;
        $session->open();

        // Estrutura na sessão: [artigo_id => quantidade]
        $carrinho = $session->get('th_carrinho', []);
        if (!is_array($carrinho)) {
            $carrinho = [];
        }

        if ($limpar) {
            $carrinho = [];
            $session->set('th_carrinho', $carrinho);
            Yii::$app->session->setFlash('success', 'O carrinho foi limpo.');
            return $this->redirect(['carrinho/index']);
        }

        if ($remover !== null) {
            $remId = (int)$remover;
            unset($carrinho[$remId]);
            $session->set('th_carrinho', $carrinho);
            Yii::$app->session->setFlash('info', 'Peça removida do carrinho.');
            return $this->redirect(['carrinho/index']);
        }

        if ($adicionar !== null) {
            $addId = (int)$adicionar;
            $artigo = Artigo::findOne($addId);

            if ($artigo === null || ($artigo->estado_venda ?? '') !== 'disponivel' || (int)($artigo->stock ?? 0) <= 0) {
                Yii::$app->session->setFlash('error', 'Esta peça não está disponível para compra.');
                return $this->redirect(['carrinho/index']);
            }

            $maxStock = (int)$artigo->stock;
            $qtdAtual = (int)($carrinho[$addId] ?? 0);
            $carrinho[$addId] = min($maxStock, $qtdAtual + 1);

            $session->set('th_carrinho', $carrinho);
            Yii::$app->session->setFlash('success', 'Peça adicionada ao carrinho.');
            return $this->redirect(['carrinho/index']);
        }

        // Atualização de quantidades via formulário POST
        if (Yii::$app->request->isPost) {
            $quantidadesPost = Yii::$app->request->post('qtd', []);
            if (is_array($quantidadesPost)) {
                $novoCarrinho = [];
                foreach ($quantidadesPost as $artId => $qtd) {
                    $idInt = (int)$artId;
                    $qtdInt = (int)$qtd;
                    if ($idInt > 0 && $qtdInt > 0) {
                        $artigo = Artigo::findOne($idInt);
                        if ($artigo && ($artigo->estado_venda ?? '') === 'disponivel' && (int)($artigo->stock ?? 0) > 0) {
                            $novoCarrinho[$idInt] = min((int)$artigo->stock, $qtdInt);
                        }
                    }
                }
                $carrinho = $novoCarrinho;
                $session->set('th_carrinho', $carrinho);
                Yii::$app->session->setFlash('success', 'Quantidades do carrinho atualizadas.');
            }
            return $this->redirect(['carrinho/index']);
        }

        // Carregar artigos reais da BD para os itens no carrinho
        $itens = [];
        $subtotal = 0.0;

        if (!empty($carrinho)) {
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

            foreach ($artigos as $art) {
                $idInt = (int)$art->id;
                $qtd = min((int)($carrinho[$idInt] ?? 1), max(1, (int)($art->stock ?? 1)));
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
        }

        return $this->render('/loja/carrinho', [
            'itens' => $itens,
            'subtotal' => $subtotal,
        ]);
    }
}