<?php

namespace backend\models;

use common\models\User;
use Yii;
use yii\base\Model;

/**
 * Formulário para criar e editar utilizadores no back-office.
 */
class UserForm extends Model
{
    public $username;
    public $email;
    public $password;
    public $role = 'colecionador';
    public $status = User::STATUS_ACTIVE;

    private $_user;

    public function __construct(?User $user = null, $config = [])
    {
        $this->_user = $user ?: new User();

        if (!$this->_user->isNewRecord) {
            $this->username = $this->_user->username;
            $this->email = $this->_user->email;
            $this->status = $this->_user->status;

            $roles = Yii::$app->authManager->getRolesByUser($this->_user->id);
            $this->role = $roles ? array_key_first($roles) : null;
        }

        parent::__construct($config);
    }

    public function rules()
    {
        // ao editar, o próprio utilizador não conta como repetido
        $outros = function ($query) {
            if (!$this->_user->isNewRecord) {
                $query->andWhere(['<>', 'id', $this->_user->id]);
            }
        };

        return [
            [['username', 'email'], 'trim'],
            [['username', 'email', 'role', 'status'], 'required'],
            ['username', 'string', 'min' => 2, 'max' => 255],
            ['username', 'unique', 'targetClass' => User::class, 'filter' => $outros, 'message' => 'Este username já existe.'],
            ['email', 'email'],
            ['email', 'string', 'max' => 255],
            ['email', 'unique', 'targetClass' => User::class, 'filter' => $outros, 'message' => 'Este email já existe.'],
            // a password só é obrigatória ao criar
            ['password', 'required', 'when' => function () {
                return $this->_user->isNewRecord;
            }, 'whenClient' => $this->_user->isNewRecord ? null : 'function () { return false; }'],
            ['password', 'string', 'min' => Yii::$app->params['user.passwordMinLength']],
            ['role', 'in', 'range' => array_keys(self::optsRole())],
            ['status', 'in', 'range' => array_keys(self::optsStatus())],
            // o admin não se pode trancar a si próprio
            [['role', 'status'], 'validarPropriaConta'],
        ];
    }

    public function validarPropriaConta($attribute)
    {
        if ($this->_user->isNewRecord || $this->_user->id != Yii::$app->user->id) {
            return;
        }
        if ($attribute === 'role' && $this->role !== 'admin') {
            $this->addError($attribute, 'Não pode retirar o role de admin à sua própria conta.');
        }
        if ($attribute === 'status' && $this->status != User::STATUS_ACTIVE) {
            $this->addError($attribute, 'Não pode desativar a sua própria conta.');
        }
    }

    public function attributeLabels()
    {
        return [
            'username' => 'Username',
            'email' => 'Email',
            'password' => 'Password',
            'role' => 'Role',
            'status' => 'Estado',
        ];
    }

    public static function optsRole()
    {
        $opcoes = [];
        foreach (Yii::$app->authManager->getRoles() as $role) {
            $opcoes[$role->name] = ucfirst($role->name);
        }
        ksort($opcoes);
        return $opcoes;
    }

    public static function optsStatus()
    {
        return [
            User::STATUS_ACTIVE => 'Ativo',
            User::STATUS_INACTIVE => 'Inativo',
        ];
    }

    public function getUser()
    {
        return $this->_user;
    }

    public function save()
    {
        if (!$this->validate()) {
            return false;
        }

        $user = $this->_user;
        $user->username = $this->username;
        $user->email = $this->email;
        $user->status = (int) $this->status;

        if ($user->isNewRecord) {
            $user->generateAuthKey();
        }
        if (!empty($this->password)) {
            $user->setPassword($this->password);
            $user->generateAuthKey();
        }

        if (!$user->save()) {
            return false;
        }

        $auth = Yii::$app->authManager;
        $auth->revokeAll($user->id);
        $auth->assign($auth->getRole($this->role), $user->id);

        return true;
    }
}
