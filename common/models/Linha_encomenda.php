<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "linha_encomenda".
 *
 * @property int $id
 * @property int $encomenda_id
 * @property int $artigo_id
 * @property float $preco_unitario
 * @property int $quantidade
 *
 * @property Artigo $artigo
 * @property Encomenda $encomenda
 */
class Linha_encomenda extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'linha_encomenda';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['preco_unitario'], 'default', 'value' => 0.00],
            [['quantidade'], 'default', 'value' => 1],
            [['encomenda_id', 'artigo_id'], 'required'],
            [['encomenda_id', 'artigo_id', 'quantidade'], 'integer'],
            [['preco_unitario'], 'number'],
            [['artigo_id'], 'exist', 'skipOnError' => true, 'targetClass' => Artigo::class, 'targetAttribute' => ['artigo_id' => 'id']],
            [['encomenda_id'], 'exist', 'skipOnError' => true, 'targetClass' => Encomenda::class, 'targetAttribute' => ['encomenda_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'encomenda_id' => 'Encomenda ID',
            'artigo_id' => 'Artigo ID',
            'preco_unitario' => 'Preco Unitario',
            'quantidade' => 'Quantidade',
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

    /**
     * Gets query for [[Encomenda]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getEncomenda()
    {
        return $this->hasOne(Encomenda::class, ['id' => 'encomenda_id']);
    }

}
