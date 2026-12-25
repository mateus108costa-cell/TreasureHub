<?php

declare(strict_types=1);

namespace backend\tests\Functional;

use backend\tests\Support\FunctionalTester;
use common\fixtures\UserFixture;
use Yii;

final class LoginCest
{
    public function _fixtures(): array
    {
        return [
            'user' => [
                'class' => UserFixture::class,
                'dataFile' => codecept_data_dir() . 'login_data.php',
            ],
        ];
    }

    public function loginUser(FunctionalTester $I): void
    {
        $auth = Yii::$app->authManager;
        $auth->assign($auth->getRole('admin'), $I->grabFixture('user', 0)->id);

        $I->amOnRoute('/site/login');
        $I->fillField('LoginForm[username]', 'erau');
        $I->fillField('LoginForm[password]', 'password_0');
        $I->click('login-button');

        $I->seeLink('Sair (erau)');
        $I->dontSeeLink('Login');
        $I->dontSeeLink('Signup');
    }
}
