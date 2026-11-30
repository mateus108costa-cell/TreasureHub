<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "artigo".
 *
 * @property int $id
 * @property int $categoria_id
 * @property string $titulo
 * @property string|null $descricao
 * @property float $preco
 * @property int $stock
 * @property string|null $condicao Estado fisico da peca
 * @property string|null $origem Periodo historico da peca
 * @property int $destaque
 * @property string $estado_venda Estado comercial atual do artigo na plataforma
 * @property int $created_at Timestamp de criacao (Unix epoch) — gerido pelo TimestampBehavior do Yii2
 * @property int $updated_at Timestamp de ultima atualizacao (Unix epoch) — gerido pelo TimestampBehavior do Yii2
 *
 * @property Avaliacao[] $avaliacaos
 * @property Categoria $categoria
 * @property ImagemArtigo[] $imagemArtigos
 * @property LinhaEncomenda[] $linhaEncomendas
 */
class Artigo extends \yii\db\ActiveRecord
{

    /**
     * ENUM field values
     */
    const CONDICAO_MINT_COMO_NOVO = 'Mint / Como Novo';
    const CONDICAO_SOBERBO_EXCELENTE = 'Soberbo / Excelente';
    const CONDICAO_MUITO_BOM = 'Muito Bom';
    const CONDICAO_BOM = 'Bom';
    const CONDICAO_RAZOAVEL = 'Razoável';
    const CONDICAO_PRECISA_DE_RESTAURO = 'Precisa de Restauro';
    const ORIGEM_ANTIGUIDADE_CLASSICA = 'Antiguidade Clássica';
    const ORIGEM_IDADE_MEDIA = 'Idade Média';
    const ORIGEM_RENASCIMENTO = 'Renascimento';
    const ESTADO_VENDA_DISPONIVEL = 'disponivel';
    const ESTADO_VENDA_VENDIDO = 'vendido';
    const ESTADO_VENDA_EM_AVALIACAO = 'em_avaliacao';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'artigo';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['descricao'], 'default', 'value' => null],
            [['preco'], 'default', 'value' => 0.00],
            [['destaque'], 'default', 'value' => 1],
            [['condicao'], 'default', 'value' => 'Soberbo / Excelente'],
            [['origem'], 'default', 'value' => 'Século XX (Vintage)'],
            [['estado_venda'], 'default', 'value' => 'disponivel'],
            [['updated_at'], 'default', 'value' => 0],
            [['categoria_id', 'titulo'], 'required'],
            [['categoria_id', 'stock', 'destaque', 'created_at', 'updated_at'], 'integer'],
            [['descricao', 'condicao', 'origem', 'estado_venda'], 'string'],
            [['preco'], 'number'],
            [['titulo'], 'string', 'max' => 255],
            ['condicao', 'in', 'range' => array_keys(self::optsCondicao())],
            ['origem', 'in', 'range' => array_keys(self::optsOrigem())],
            ['estado_venda', 'in', 'range' => array_keys(self::optsEstadoVenda())],
            [['categoria_id'], 'exist', 'skipOnError' => true, 'targetClass' => Categoria::class, 'targetAttribute' => ['categoria_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'categoria_id' => 'Categoria ID',
            'titulo' => 'Titulo',
            'descricao' => 'Descricao',
            'preco' => 'Preco',
            'stock' => 'Stock',
            'condicao' => 'Condicao',
            'origem' => 'Origem',
            'destaque' => 'Destaque',
            'estado_venda' => 'Estado Venda',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[Avaliacaos]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAvaliacaos()
    {
        return $this->hasMany(Avaliacao::class, ['artigo_id' => 'id']);
    }

    /**
     * Gets query for [[Categoria]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCategoria()
    {
        return $this->hasOne(Categoria::class, ['id' => 'categoria_id']);
    }

    /**
     * Gets query for [[ImagemArtigos]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getImagemArtigos()
    {
        return $this->hasMany(ImagemArtigo::class, ['artigo_id' => 'id']);
    }

    /**
     * Gets query for [[LinhaEncomendas]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getLinhaEncomendas()
    {
        return $this->hasMany(LinhaEncomenda::class, ['artigo_id' => 'id']);
    }


    /**
     * column condicao ENUM value labels
     * @return string[]
     */
    public static function optsCondicao()
    {
        return [
            self::CONDICAO_MINT_COMO_NOVO => 'Mint / Como Novo',
            self::CONDICAO_SOBERBO_EXCELENTE => 'Soberbo / Excelente',
            self::CONDICAO_MUITO_BOM => 'Muito Bom',
            self::CONDICAO_BOM => 'Bom',
            self::CONDICAO_RAZOAVEL => 'Razoável',
            self::CONDICAO_PRECISA_DE_RESTAURO => 'Precisa de Restauro',
        ];
    }

    /**
     * column origem ENUM value labels
     * @return string[]
     */
    public static function optsOrigem()
    {
        return [
            self::ORIGEM_ANTIGUIDADE_CLASSICA => 'Antiguidade Clássica',
            self::ORIGEM_IDADE_MEDIA => 'Idade Média',
            self::ORIGEM_RENASCIMENTO => 'Renascimento',
        ];
    }

    /**
     * column estado_venda ENUM value labels
     * @return string[]
     */
    public static function optsEstadoVenda()
    {
        return [
            self::ESTADO_VENDA_DISPONIVEL => 'disponivel',
            self::ESTADO_VENDA_VENDIDO => 'vendido',
            self::ESTADO_VENDA_EM_AVALIACAO => 'em_avaliacao',
        ];
    }

    /**
     * @return string
     */
    public function displayCondicao()
    {
        return self::optsCondicao()[$this->condicao];
    }

    /**
     * @return bool
     */
    public function isCondicaoMintComoNovo()
    {
        return $this->condicao === self::CONDICAO_MINT_COMO_NOVO;
    }

    public function setCondicaoToMintComoNovo()
    {
        $this->condicao = self::CONDICAO_MINT_COMO_NOVO;
    }

    /**
     * @return bool
     */
    public function isCondicaoSoberboExcelente()
    {
        return $this->condicao === self::CONDICAO_SOBERBO_EXCELENTE;
    }

    public function setCondicaoToSoberboExcelente()
    {
        $this->condicao = self::CONDICAO_SOBERBO_EXCELENTE;
    }

    /**
     * @return bool
     */
    public function isCondicaoMuitoBom()
    {
        return $this->condicao === self::CONDICAO_MUITO_BOM;
    }

    public function setCondicaoToMuitoBom()
    {
        $this->condicao = self::CONDICAO_MUITO_BOM;
    }

    /**
     * @return bool
     */
    public function isCondicaoBom()
    {
        return $this->condicao === self::CONDICAO_BOM;
    }

    public function setCondicaoToBom()
    {
        $this->condicao = self::CONDICAO_BOM;
    }

    /**
     * @return bool
     */
    public function isCondicaoRazoavel()
    {
        return $this->condicao === self::CONDICAO_RAZOAVEL;
    }

    public function setCondicaoToRazoavel()
    {
        $this->condicao = self::CONDICAO_RAZOAVEL;
    }

    /**
     * @return bool
     */
    public function isCondicaoPrecisaDeRestauro()
    {
        return $this->condicao === self::CONDICAO_PRECISA_DE_RESTAURO;
    }

    public function setCondicaoToPrecisaDeRestauro()
    {
        $this->condicao = self::CONDICAO_PRECISA_DE_RESTAURO;
    }

    /**
     * @return string
     */
    public function displayOrigem()
    {
        return self::optsOrigem()[$this->origem];
    }

    /**
     * @return bool
     */
    public function isOrigemAntiguidadeClassica()
    {
        return $this->origem === self::ORIGEM_ANTIGUIDADE_CLASSICA;
    }

    public function setOrigemToAntiguidadeClassica()
    {
        $this->origem = self::ORIGEM_ANTIGUIDADE_CLASSICA;
    }

    /**
     * @return bool
     */
    public function isOrigemIdadeMedia()
    {
        return $this->origem === self::ORIGEM_IDADE_MEDIA;
    }

    public function setOrigemToIdadeMedia()
    {
        $this->origem = self::ORIGEM_IDADE_MEDIA;
    }

    /**
     * @return bool
     */
    public function isOrigemRenascimento()
    {
        return $this->origem === self::ORIGEM_RENASCIMENTO;
    }

    public function setOrigemToRenascimento()
    {
        $this->origem = self::ORIGEM_RENASCIMENTO;
    }

    /**
     * @return string
     */
    public function displayEstadoVenda()
    {
        return self::optsEstadoVenda()[$this->estado_venda];
    }

    /**
     * @return bool
     */
    public function isEstadoVendaDisponivel()
    {
        return $this->estado_venda === self::ESTADO_VENDA_DISPONIVEL;
    }

    public function setEstadoVendaToDisponivel()
    {
        $this->estado_venda = self::ESTADO_VENDA_DISPONIVEL;
    }

    /**
     * @return bool
     */
    public function isEstadoVendaVendido()
    {
        return $this->estado_venda === self::ESTADO_VENDA_VENDIDO;
    }

    public function setEstadoVendaToVendido()
    {
        $this->estado_venda = self::ESTADO_VENDA_VENDIDO;
    }

    /**
     * @return bool
     */
    public function isEstadoVendaEmavaliacao()
    {
        return $this->estado_venda === self::ESTADO_VENDA_EM_AVALIACAO;
    }

    public function setEstadoVendaToEmavaliacao()
    {
        $this->estado_venda = self::ESTADO_VENDA_EM_AVALIACAO;
    }
}
