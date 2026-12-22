<?php

namespace backend\modules\api\controllers;

use common\models\Encomenda;
use Yii;
use yii\data\ActiveDataProvider;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;
use common\models\Artigo;
use common\models\Linha_encomenda;
use yii\web\UnprocessableEntityHttpException;

class EncomendaController extends BaseController
{
    public $modelClass = 'common\models\Encomenda';

    public function actions()
    {
        $actions = parent::actions();
        unset($actions['create']);
        $actions['index']['prepareDataProvider'] = [$this, 'prepararLista'];
        return $actions;
    }

    // O admin vê todas as encomendas, os outros só as suas
    public function prepararLista()
    {
        $query = Encomenda::find();
        if (!Yii::$app->user->can('gerirEncomenda')) {
            $query->andWhere(['user_id' => Yii::$app->user->id]);
        }
        return new ActiveDataProvider(['query' => $query]);
    }

    public function checkAccess($action, $model = null, $params = [])
    {
        if (Yii::$app->user->can('gerirEncomenda')) {
            return;
        }
        if (in_array($action, ['update', 'delete'])) {
            throw new ForbiddenHttpException('Só o administrador pode alterar encomendas.');
        }
        if ($model !== null && $model->user_id != Yii::$app->user->id) {
            throw new ForbiddenHttpException('Esta encomenda não é tua.');
        }
    }
    public function actionLinhas($id)
    {
        $encomenda = Encomenda::findOne($id);
        if ($encomenda === null) {
            throw new NotFoundHttpException('Encomenda não encontrada.');
        }
        $this->checkAccess('view', $encomenda);
        return $encomenda->linhaEncomendas;
    }
    public function actionCreate()
    {
        if (!Yii::$app->user->can('comprar')) {
            throw new ForbiddenHttpException('Não tem permissão para comprar.');
        }

        $pedido = Yii::$app->request->post();
        $linhas = $pedido['linhas'] ?? [];
        if (empty($pedido['morada_envio']) || !is_array($linhas) || empty($linhas)) {
            throw new UnprocessableEntityHttpException('Falta a morada ou as linhas.');
        }
    
        $transacao = Yii::$app->db->beginTransaction();
        try {
            // 1. Master: o servidor define o dono e o estado
            $user = Yii::$app->user->identity;
            $encomenda = new Encomenda();
            $encomenda->user_id = $user->id;
            $encomenda->nome_cliente = $user->username;
            $encomenda->email_cliente = $user->email;
            $encomenda->morada_envio = $pedido['morada_envio'];
            $encomenda->metodo_pagamento = $pedido['metodo_pagamento'] ?? null;
            $encomenda->estado = Encomenda::ESTADO_PENDENTE;
            if (!$encomenda->save()) {
                $transacao->rollBack();
                return $encomenda;
            }
    
            // 2. Detail: uma linha por artigo, com o preço da base de dados
            $total = 0;
            foreach ($linhas as $dados) {
                $artigo = Artigo::findOne((int) ($dados['artigo_id'] ?? 0));
                $quantidade = (int) ($dados['quantidade'] ?? 1);
                if (!$artigo || !$artigo->isEstadoVendaDisponivel() || $quantidade < 1 || $artigo->stock < $quantidade) {
                    throw new UnprocessableEntityHttpException('Artigo indisponível ou sem stock.');
                }
    
                $linha = new Linha_encomenda();
                $linha->encomenda_id = $encomenda->id;
                $linha->artigo_id = $artigo->id;
                $linha->preco_unitario = $artigo->preco;
                $linha->quantidade = $quantidade;
                $linha->save(false);
    
                // 3. Descontar o stock
                $artigo->stock -= $quantidade;
                if ($artigo->stock == 0) {
                    $artigo->setEstadoVendaToVendido();
                }
                $artigo->save(false);
    
                $total += $artigo->preco * $quantidade;
            }
    
            // 4. Total com portes, com a mesma regra do site
            $encomenda->valor_total = $total + ($total >= 250 ? 0 : 15);
            $encomenda->save(false);
            $transacao->commit();
        } catch (\Throwable $e) {
            $transacao->rollBack();
            throw $e;
        }
    
        $encomenda->refresh();
        Yii::$app->response->statusCode = 201;
        return $encomenda;
    }
}
