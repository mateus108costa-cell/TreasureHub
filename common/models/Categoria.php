<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "categoria".
 *
 * @property int $id
 * @property string $nome
 * @property string|null $descricao
 * @property int $created_at Timestamp de criacao (Unix epoch) — gerido pelo TimestampBehavior do Yii2
 * @property int $updated_at Timestamp de ultima atualizacao (Unix epoch) — gerido pelo TimestampBehavior do Yii2
 *
 * @property Artigo[] $artigos
 */
class Categoria extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'categoria';
    }

    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [\yii\behaviors\TimestampBehavior::class];
    }

    public function rules()
    {
        return [
            [['descricao'], 'default', 'value' => null],
            [['updated_at'], 'default', 'value' => 0],
            [['nome'], 'required'],
            [['descricao'], 'string'],
            [['created_at', 'updated_at'], 'integer'],
            [['nome'], 'string', 'max' => 100],
            [['nome'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'nome' => 'Nome',
            'descricao' => 'Descrição',
            'created_at' => 'Criado em',
            'updated_at' => 'Atualizado em',
        ];
    }

    /**
     * Gets query for [[Artigos]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getArtigos()
    {
        return $this->hasMany(Artigo::class, ['categoria_id' => 'id']);
    }

}
