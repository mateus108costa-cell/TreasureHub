<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "imagem_artigo".
 *
 * @property int $id
 * @property int $artigo_id
 * @property string $caminho_ficheiro
 * @property int $foto_capa
 *
 * @property Artigo $artigo
 */
class Imagem_artigo extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'imagem_artigo';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['foto_capa'], 'default', 'value' => 0],
            [['artigo_id', 'caminho_ficheiro'], 'required'],
            [['artigo_id', 'foto_capa'], 'integer'],
            [['caminho_ficheiro'], 'string', 'max' => 255],
            [['artigo_id'], 'exist', 'skipOnError' => true, 'targetClass' => Artigo::class, 'targetAttribute' => ['artigo_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'artigo_id' => 'Artigo ID',
            'caminho_ficheiro' => 'Caminho Ficheiro',
            'foto_capa' => 'Foto Capa',
        ];
    }

    /**
     * Gets query for [[Artigo]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getArtigo()
    {
        return $this->hasOne(Artigo::class, ['id' => 'artigo_id']);
    }

}
