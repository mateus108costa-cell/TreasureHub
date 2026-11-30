<?php

namespace backend\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\Avaliacao;

/**
 * AvaliacaoSearch represents the model behind the search form of `common\models\Avaliacao`.
 */
class AvaliacaoSearch extends Avaliacao
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'artigo_id', 'user_id', 'created_at', 'updated_at'], 'integer'],
            [['valor_sugerido'], 'number'],
            [['mensagem_utilizador', 'resposta_avaliador', 'estado_avaliacao'], 'safe'],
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
        $query = Avaliacao::find();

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
            'artigo_id' => $this->artigo_id,
            'user_id' => $this->user_id,
            'valor_sugerido' => $this->valor_sugerido,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ]);

        $query->andFilterWhere(['like', 'mensagem_utilizador', $this->mensagem_utilizador])
            ->andFilterWhere(['like', 'resposta_avaliador', $this->resposta_avaliador])
            ->andFilterWhere(['like', 'estado_avaliacao', $this->estado_avaliacao]);

        return $dataProvider;
    }
}
