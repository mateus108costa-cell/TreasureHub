<?php

declare(strict_types=1);

namespace backend\tests\Functional;

use backend\tests\Support\FunctionalTester;
use common\fixtures\CategoriaFixture;
use common\fixtures\UserFixture;
use common\models\Artigo;
use Yii;

final class ArtigoCest
{
    public function _fixtures(): array
    {
        return [
            'user' => [
                'class' => UserFixture::class,
                'dataFile' => codecept_data_dir() . 'login_data.php',
            ],
            'categoria' => [
                'class' => CategoriaFixture::class,
                'dataFile' => Yii::getAlias('@common/tests/Support/data/categoria.php'),
            ],
        ];
    }

    public function criarArtigo(FunctionalTester $I): void
    {
        // O utilizador de teste precisa da role admin para entrar no back-office
        $user = $I->grabFixture('user', 0);
        $auth = Yii::$app->authManager;
        $auth->assign($auth->getRole('admin'), $user->id);

        $I->amLoggedInAs($user->id);
        $I->amOnRoute('artigo/create');
        $I->submitForm('#artigo-form', [
            'Artigo[categoria_id]' => 1,
            'Artigo[titulo]' => 'Relógio de teste',
            'Artigo[preco]' => 150,
            'Artigo[stock]' => 1,
        ]);

        $I->see('Relógio de teste', 'h1');
        $I->seeRecord(Artigo::class, [
            'titulo' => 'Relógio de teste',
            'preco' => 150,
        ]);
    }
}
