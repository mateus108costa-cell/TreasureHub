<?php

namespace common\models;

use Yii;
use common\mosquitto\Publicador;
/**
 * This is the model class for table "encomenda".
 *
 * @property int $id
 * @property int|null $user_id
 * @property string $data_registo
 * @property float $valor_total
 * @property string $estado Estado atual do envio da encomenda
 * @property string $metodo_pagamento
 * @property string|null $codigo_rastreio
 * @property string|null $nome_cliente
 * @property string|null $email_cliente
 * @property string|null $telefone_cliente
 * @property string|null $morada_envio
 *
 * @property LinhaEncomenda[] $linhaEncomendas
 * @property User $user
 */
class Encomenda extends \yii\db\ActiveRecord
{

    /**
     * ENUM field values
     */
    const ESTADO_PENDENTE = 'pendente';
    const ESTADO_PAGO = 'pago';
    const ESTADO_ENTREGAR = 'entregar';
    const ESTADO_ENTREGUE = 'entregue';
    const ESTADO_CANCELADO = 'cancelado';
    const METODO_PAGAMENTO_REFERENCIA_MULTIBANCO = 'Referência Multibanco';
    const METODO_PAGAMENTO_MBWAY = 'MBWay';
    const METODO_PAGAMENTO_CARTAO_DE_CREDITO = 'Cartão de Crédito';
    const METODO_PAGAMENTO_PAYPAL = 'PayPal';
    const METODO_PAGAMENTO_TRANSFERENCIA_BANCARIA = 'Transferência Bancária';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'encomenda';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['user_id', 'codigo_rastreio', 'nome_cliente', 'email_cliente', 'telefone_cliente', 'morada_envio'], 'default', 'value' => null],
            [['valor_total'], 'default', 'value' => 0.00],
            [['estado'], 'default', 'value' => 'pago'],
            [['metodo_pagamento'], 'default', 'value' => 'Referência Multibanco'],
            [['user_id'], 'integer'],
            [['data_registo'], 'safe'],
            [['valor_total'], 'number'],
            [['estado', 'metodo_pagamento', 'morada_envio'], 'string'],
            [['codigo_rastreio'], 'string', 'max' => 100],
            [['nome_cliente', 'email_cliente'], 'string', 'max' => 255],
            [['telefone_cliente'], 'string', 'max' => 50],
            ['estado', 'in', 'range' => array_keys(self::optsEstado())],
            ['metodo_pagamento', 'in', 'range' => array_keys(self::optsMetodoPagamento())],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['user_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'user_id' => 'Utilizador',
            'data_registo' => 'Data de registo',
            'valor_total' => 'Valor total',
            'estado' => 'Estado',
            'metodo_pagamento' => 'Método de pagamento',
            'codigo_rastreio' => 'Código de rastreio',
            'nome_cliente' => 'Nome do cliente',
            'email_cliente' => 'Email do cliente',
            'telefone_cliente' => 'Telefone',
            'morada_envio' => 'Morada de envio',
        ];
    }

    /**
     * Gets query for [[LinhaEncomendas]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getLinhaEncomendas()
    {
        return $this->hasMany(Linha_encomenda::class, ['encomenda_id' => 'id']);
    }

    /**
     * Gets query for [[User]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }


    /**
     * column estado ENUM value labels
     * @return string[]
     */
    public static function optsEstado()
    {
        return [
            self::ESTADO_PENDENTE => 'Pendente',
            self::ESTADO_PAGO => 'Pago',
            self::ESTADO_ENTREGAR => 'A entregar',
            self::ESTADO_ENTREGUE => 'Entregue',
            self::ESTADO_CANCELADO => 'Cancelado',
        ];
    }

    /**
     * column metodo_pagamento ENUM value labels
     * @return string[]
     */
    public static function optsMetodoPagamento()
    {
        return [
            self::METODO_PAGAMENTO_REFERENCIA_MULTIBANCO => 'Referência Multibanco',
            self::METODO_PAGAMENTO_MBWAY => 'MBWay',
            self::METODO_PAGAMENTO_CARTAO_DE_CREDITO => 'Cartão de Crédito',
            self::METODO_PAGAMENTO_PAYPAL => 'PayPal',
            self::METODO_PAGAMENTO_TRANSFERENCIA_BANCARIA => 'Transferência Bancária',
        ];
    }

    /**
     * @return string
     */
    public function displayEstado()
    {
        return self::optsEstado()[$this->estado];
    }

    /**
     * @return bool
     */
    public function isEstadoPendente()
    {
        return $this->estado === self::ESTADO_PENDENTE;
    }

    public function setEstadoToPendente()
    {
        $this->estado = self::ESTADO_PENDENTE;
    }

    /**
     * @return bool
     */
    public function isEstadoPago()
    {
        return $this->estado === self::ESTADO_PAGO;
    }

    public function setEstadoToPago()
    {
        $this->estado = self::ESTADO_PAGO;
    }

    /**
     * @return bool
     */
    public function isEstadoEntregar()
    {
        return $this->estado === self::ESTADO_ENTREGAR;
    }

    public function setEstadoToEntregar()
    {
        $this->estado = self::ESTADO_ENTREGAR;
    }

    /**
     * @return bool
     */
    public function isEstadoEntregue()
    {
        return $this->estado === self::ESTADO_ENTREGUE;
    }

    public function setEstadoToEntregue()
    {
        $this->estado = self::ESTADO_ENTREGUE;
    }

    /**
     * @return bool
     */
    public function isEstadoCancelado()
    {
        return $this->estado === self::ESTADO_CANCELADO;
    }

    public function setEstadoToCancelado()
    {
        $this->estado = self::ESTADO_CANCELADO;
    }

    /**
     * @return string
     */
    public function displayMetodoPagamento()
    {
        return self::optsMetodoPagamento()[$this->metodo_pagamento];
    }

    /**
     * @return bool
     */
    public function isMetodoPagamentoReferenciaMultibanco()
    {
        return $this->metodo_pagamento === self::METODO_PAGAMENTO_REFERENCIA_MULTIBANCO;
    }

    public function setMetodoPagamentoToReferenciaMultibanco()
    {
        $this->metodo_pagamento = self::METODO_PAGAMENTO_REFERENCIA_MULTIBANCO;
    }

    /**
     * @return bool
     */
    public function isMetodoPagamentoMbway()
    {
        return $this->metodo_pagamento === self::METODO_PAGAMENTO_MBWAY;
    }

    public function setMetodoPagamentoToMbway()
    {
        $this->metodo_pagamento = self::METODO_PAGAMENTO_MBWAY;
    }

    /**
     * @return bool
     */
    public function isMetodoPagamentoCartaoDeCredito()
    {
        return $this->metodo_pagamento === self::METODO_PAGAMENTO_CARTAO_DE_CREDITO;
    }

    public function setMetodoPagamentoToCartaoDeCredito()
    {
        $this->metodo_pagamento = self::METODO_PAGAMENTO_CARTAO_DE_CREDITO;
    }

    /**
     * @return bool
     */
    public function isMetodoPagamentoPaypal()
    {
        return $this->metodo_pagamento === self::METODO_PAGAMENTO_PAYPAL;
    }

    public function setMetodoPagamentoToPaypal()
    {
        $this->metodo_pagamento = self::METODO_PAGAMENTO_PAYPAL;
    }

    /**
     * @return bool
     */
    public function isMetodoPagamentoTransferenciaBancaria()
    {
        return $this->metodo_pagamento === self::METODO_PAGAMENTO_TRANSFERENCIA_BANCARIA;
    }

    public function setMetodoPagamentoToTransferenciaBancaria()
    {
        $this->metodo_pagamento = self::METODO_PAGAMENTO_TRANSFERENCIA_BANCARIA;
    }
    public function afterSave($insert, $changedAttributes)
    {
        parent::afterSave($insert, $changedAttributes);
        if (!$insert && $this->user_id && array_key_exists('estado', $changedAttributes)) {
            Publicador::publicar('ENCOMENDA_' . $this->user_id, [
                'id' => $this->id,
                'estado' => $this->estado,
            ]);
        }
    }
}
