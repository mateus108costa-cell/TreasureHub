<?php

namespace frontend\controllers;

use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use common\models\Artigo;
use common\models\Categoria;
use common\models\Imagem_artigo;

class CatalogoController extends Controller
{
    public function actionIndex($categoria = null, $epoca = null, $certificacao = null, $ordem = 'recentes')
    {
        $query = Artigo::find()
            ->where(['estado_venda' => 'disponivel']);

        if (!empty($categoria)) {
            $query->andWhere(['categoria_id' => $categoria]);
        }

        if (!empty($epoca)) {
            $query->andWhere(['origem' => $epoca]);
        }

        if (!empty($certificacao)) {
            $query->andWhere(['condicao' => $certificacao]);
        }

        switch ($ordem) {
            case 'preco_asc':
                $query->orderBy(['preco' => SORT_ASC]);
                break;
            case 'preco_desc':
                $query->orderBy(['preco' => SORT_DESC]);
                break;
            case 'nome':
                $query->orderBy(['titulo' => SORT_ASC]);
                break;
            default:
                $query->orderBy(['id' => SORT_DESC]);
                break;
        }

        $produtos = $query->all();

        $catPk = Categoria::primaryKey()[0] ?? 'id';
        $categorias = Categoria::find()->orderBy([$catPk => SORT_ASC])->all();

        // Contagem de artigos disponíveis agrupada por categoria_id
        $rowsContagem = Artigo::find()
            ->select(['categoria_id', 'COUNT(*) AS total'])
            ->where(['estado_venda' => 'disponivel'])
            ->groupBy('categoria_id')
            ->asArray()
            ->all();

        $contagemPorCategoria = [];
        foreach ($rowsContagem as $row) {
            $contagemPorCategoria[(int)$row['categoria_id']] = (int)$row['total'];
        }

        $totalGeral = array_sum($contagemPorCategoria);

        // Imagens da tabela imagem_artigo (prioridade para foto_capa = 1)
        $todasImagens = Imagem_artigo::find()
            ->orderBy(['foto_capa' => SORT_DESC, 'id' => SORT_ASC])
            ->all();

        $imagensPorArtigo = [];
        foreach ($todasImagens as $imgReg) {
            $artId = (int)$imgReg->artigo_id;
            if (!isset($imagensPorArtigo[$artId]) && !empty($imgReg->caminho_ficheiro)) {
                $imagensPorArtigo[$artId] = $imgReg->caminho_ficheiro;
            }
        }

        return $this->render('/loja/catalogo', [
            'produtos' => $produtos,
            'categorias' => $categorias,
            'totalGeral' => $totalGeral,
            'contagemPorCategoria' => $contagemPorCategoria,
            'imagensPorArtigo' => $imagensPorArtigo,
            'categoriaAtiva' => $categoria,
            'epocaAtiva' => $epoca,
            'certificacaoAtiva' => $certificacao,
            'ordemAtiva' => $ordem,
        ]);
    }

    public function actionDetalhe($id)
    {
        $produto = Artigo::findOne($id);

        if ($produto === null) {
            throw new NotFoundHttpException('A peça solicitada não foi encontrada.');
        }

        $imagens = Imagem_artigo::find()
            ->where(['artigo_id' => $produto->id])
            ->orderBy(['foto_capa' => SORT_DESC, 'id' => SORT_ASC])
            ->all();

        return $this->render('/loja/detalhe_produto', [
            'produto' => $produto,
            'imagens' => $imagens,
        ]);
    }
}