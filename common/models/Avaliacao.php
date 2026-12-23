<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "avaliacao".
 *
 * @property int $id
 * @property int $artigo_id
 * @property int $user_id
 * @property float|null $valor_sugerido
 * @property string|null $mensagem_utilizador
 * @property string|null $resposta_avaliador
 * @property string $estado_avaliacao
 * @property int $created_at Timestamp de criacao (Unix epoch) — gerido pelo TimestampBehavior do Yii2
 * @property int $updated_at Timestamp de ultima atualizacao (Unix epoch) — gerido pelo TimestampBehavior do Yii2
 *
 * @property Artigo $artigo
 * @property User $user
 */
class Avaliacao extends \yii\db\ActiveRecord
{

    /**
     * ENUM field values
     */
    const ESTADO_AVALIACAO_PENDENTE = 'pendente';
    const ESTADO_AVALIACAO_EM_ANALISE = 'em_analise';
    const ESTADO_AVALIACAO_ACEITE = 'aceite';
    const ESTADO_AVALIACAO_RECUSADO = 'recusado';

    const SCENARIO_RESPONDER = 'responder';

    public function scenarios()
    {
        $scenarios = parent::scenarios();
        $scenarios[self::SCENARIO_RESPONDER] = ['valor_sugerido', 'resposta_avaliador', 'estado_avaliacao'];
        return $scenarios;
    }

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'avaliacao';
    }

    public function behaviors()
    {
        return [\yii\behaviors\TimestampBehavior::class];
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['valor_sugerido', 'mensagem_utilizador', 'resposta_avaliador'], 'default', 'value' => null],
            [['estado_avaliacao'], 'default', 'value' => 'pendente'],
            [['updated_at'], 'default', 'value' => 0],
            [['artigo_id', 'user_id'], 'required'],
            [['artigo_id', 'user_id', 'created_at', 'updated_at'], 'integer'],
            [['valor_sugerido'], 'number'],
            [['mensagem_utilizador', 'resposta_avaliador', 'estado_avaliacao'], 'string'],
            ['estado_avaliacao', 'in', 'range' => array_keys(self::optsEstadoAvaliacao())],
            [['artigo_id'], 'exist', 'skipOnError' => true, 'targetClass' => Artigo::class, 'targetAttribute' => ['artigo_id' => 'id']],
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
            'artigo_id' => 'Artigo',
            'user_id' => 'Utilizador',
            'valor_sugerido' => 'Valor Sugerido',
            'mensagem_utilizador' => 'Mensagem do utilizador',
            'resposta_avaliador' => 'Resposta do avaliador',
            'estado_avaliacao' => 'Estado',
            'created_at' => 'Criado em',
            'updated_at' => 'Atualizado em',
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
     * Gets query for [[User]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }


    /**
     * column estado_avaliacao ENUM value labels
     * @return string[]
     */
    public static function optsEstadoAvaliacao()
    {
        return [
            self::ESTADO_AVALIACAO_PENDENTE => 'Pendente',
            self::ESTADO_AVALIACAO_EM_ANALISE => 'Em análise',
            self::ESTADO_AVALIACAO_ACEITE => 'Aceite',
            self::ESTADO_AVALIACAO_RECUSADO => 'Recusado',
        ];
    }

    /**
     * @return string
     */
    public function displayEstadoAvaliacao()
    {
        return self::optsEstadoAvaliacao()[$this->estado_avaliacao];
    }

    /**
     * @return bool
     */
    public function isEstadoAvaliacaoPendente()
    {
        return $this->estado_avaliacao === self::ESTADO_AVALIACAO_PENDENTE;
    }

    public function setEstadoAvaliacaoToPendente()
    {
        $this->estado_avaliacao = self::ESTADO_AVALIACAO_PENDENTE;
    }

    /**
     * @return bool
     */
    public function isEstadoAvaliacaoEmanalise()
    {
        return $this->estado_avaliacao === self::ESTADO_AVALIACAO_EM_ANALISE;
    }

    public function setEstadoAvaliacaoToEmanalise()
    {
        $this->estado_avaliacao = self::ESTADO_AVALIACAO_EM_ANALISE;
    }

    /**
     * @return bool
     */
    public function isEstadoAvaliacaoAceite()
    {
        return $this->estado_avaliacao === self::ESTADO_AVALIACAO_ACEITE;
    }

    public function setEstadoAvaliacaoToAceite()
    {
        $this->estado_avaliacao = self::ESTADO_AVALIACAO_ACEITE;
    }

    /**
     * @return bool
     */
    public function isEstadoAvaliacaoRecusado()
    {
        return $this->estado_avaliacao === self::ESTADO_AVALIACAO_RECUSADO;
    }

    public function setEstadoAvaliacaoToRecusado()
    {
        $this->estado_avaliacao = self::ESTADO_AVALIACAO_RECUSADO;
    }
}
