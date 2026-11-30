<?php

namespace backend\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\Imagem_Artigo;

/**
 * ImagemArtigoSearch represents the model behind the search form of `common\models\Imagem_Artigo`.
 */
class ImagemArtigoSearch extends Imagem_Artigo
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'artigo_id', 'foto_capa'], 'integer'],
            [['caminho_ficheiro'], 'safe'],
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
        $query = Imagem_Artigo::find();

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
            'foto_capa' => $this->foto_capa,
        ]);

        $query->andFilterWhere(['like', 'caminho_ficheiro', $this->caminho_ficheiro]);

        return $dataProvider;
    }
}
