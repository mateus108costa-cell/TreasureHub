<?php

namespace backend\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\Encomenda;

/**
 * EncomendaSearch represents the model behind the search form of `common\models\Encomenda`.
 */
class EncomendaSearch extends Encomenda
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'user_id'], 'integer'],
            [['data_registo', 'estado', 'metodo_pagamento', 'codigo_rastreio', 'nome_cliente', 'email_cliente', 'telefone_cliente', 'morada_envio'], 'safe'],
            [['valor_total'], 'number'],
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
        $query = Encomenda::find();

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
            'user_id' => $this->user_id,
            'data_registo' => $this->data_registo,
            'valor_total' => $this->valor_total,
        ]);

        $query->andFilterWhere(['like', 'estado', $this->estado])
            ->andFilterWhere(['like', 'metodo_pagamento', $this->metodo_pagamento])
            ->andFilterWhere(['like', 'codigo_rastreio', $this->codigo_rastreio])
            ->andFilterWhere(['like', 'nome_cliente', $this->nome_cliente])
            ->andFilterWhere(['like', 'email_cliente', $this->email_cliente])
            ->andFilterWhere(['like', 'telefone_cliente', $this->telefone_cliente])
            ->andFilterWhere(['like', 'morada_envio', $this->morada_envio]);

        return $dataProvider;
    }
}
