<?php

namespace backend\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\Linha_Encomenda;

/**
 * LinhaEncomendaSearch represents the model behind the search form of `common\models\Linha_Encomenda`.
 */
class LinhaEncomendaSearch extends Linha_Encomenda
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'encomenda_id', 'artigo_id', 'quantidade'], 'integer'],
            [['preco_unitario'], 'number'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     * @param string|null $formName Form name to be used into `->load()` method.
     *
     * @return ActiveDataProvider
     */
    public function search($params, $formName = null)
    {
        $query = Linha_Encomenda::find();

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params, $formName);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'id' => $this->id,
            'encomenda_id' => $this->encomenda_id,
            'artigo_id' => $this->artigo_id,
            'preco_unitario' => $this->preco_unitario,
            'quantidade' => $this->quantidade,
        ]);

        return $dataProvider;
    }
}
