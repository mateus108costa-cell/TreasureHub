<?php

namespace backend\modules\api\controllers;
use frontend\models\SignupForm;
use Yii;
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