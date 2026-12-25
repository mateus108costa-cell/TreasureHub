<?php

namespace backend\modules\api\controllers;
use common\models\User;
use frontend\models\SignupForm;
use Yii;
use yii\base\DynamicModel;
class UserController extends BaseController
{
    public $modelClass = 'common\models\User';

    public function actions()
    {
        return [];
    }

    public function actionPerfil()
    {
        $user = \Yii::$app->user->identity;
        return [
            'id' => $user->id,
            'username' => $user->username,
            'email' => $user->email,
        ];
    }

    // Altera o username e/ou o email do próprio utilizador
    public function actionAlterarPerfil()
    {
        $user = Yii::$app->user->identity;
        $pedido = Yii::$app->request->post();

        // Um campo que não venha no pedido fica com o valor atual
        $dados = [
            'username' => $pedido['username'] ?? $user->username,
            'email' => $pedido['email'] ?? $user->email,
        ];
        // O valor tem de ser único, sem contar com o próprio utilizador
        $outros = ['not', ['id' => $user->id]];
        $form = DynamicModel::validateData($dados, [
            [['username', 'email'], 'trim'],
            [['username', 'email'], 'required'],
            ['username', 'string', 'min' => 2, 'max' => 255],
            // No Basic Auth os dois pontos separam o username da password
            ['username', 'match', 'pattern' => '/^[^:]+$/', 'message' => 'O username não pode ter dois pontos.'],
            ['email', 'string', 'max' => 255],
            ['email', 'email'],
            ['username', 'unique', 'targetClass' => User::class, 'filter' => $outros, 'message' => 'Este username já existe.'],
            ['email', 'unique', 'targetClass' => User::class, 'filter' => $outros, 'message' => 'Este email já existe.'],
        ]);
        if ($form->hasErrors()) {
            return $form;
        }

        $user->username = $form->username;
        $user->email = $form->email;
        $user->save(false);
        return $this->actionPerfil();
    }

    public function behaviors()
    {
        $behaviors = parent::behaviors();
        $behaviors['authenticator']['except'] = ['registo'];
        return $behaviors;
    }
    
    public function actionRegisto()
    {
        $form = new SignupForm();
        $form->load(Yii::$app->request->post(), '');
        $form->signup(Yii::$app->mailer, Yii::$app->params['supportEmail'], Yii::$app->name);
    
        if ($form->hasErrors()) {
            return $form;
        }
    
        Yii::$app->response->statusCode = 201;
        return ['username' => $form->username, 'email' => $form->email];
    }
}