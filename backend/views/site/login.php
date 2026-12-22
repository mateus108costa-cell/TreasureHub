<?php

use hail812\adminlte3\assets\FontAwesomeAsset;
use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var \common\models\LoginForm $model */

FontAwesomeAsset::register($this);

$this->title = 'Iniciar Sessão - Back-office TreasureHub';
?>

<div class="th-auth-section">
    <div class="container">
        <div class="row align-items-stretch justify-content-center">
            <div class="col-lg-5 col-md-6 mb-4 mb-md-0">
                <div class="th-auth-card-left">
                    <i class="fas fa-gem mb-3 th-auth-icon"></i>
                    <h2>TreasureHub</h2>
                    <p class="mb-0">Área de gestão reservada a administradores e avaliadores: artigos, categorias, avaliações e encomendas.</p>
                </div>
            </div>

            <div class="col-lg-5 col-md-6">
                <div class="th-auth-card-right">
                    <h3>Bem-vindo de volta</h3>
                    <p class="th-auth-subtitle">Introduz as tuas credenciais para acederes ao back-office.</p>

                    <?php $form = ActiveForm::begin(['id' => 'login-form']); ?>

                        <?= $form->field($model, 'username')->textInput([
                            'autofocus' => true,
                            'class' => 'form-control th-input',
                            'placeholder' => 'Nome de Utilizador',
                        ])->label(false) ?>

                        <?= $form->field($model, 'password')->passwordInput([
                            'class' => 'form-control th-input',
                            'placeholder' => 'Palavra-passe',
                        ])->label(false) ?>

                        <?= $form->field($model, 'rememberMe')->checkbox() ?>

                        <?= Html::submitButton('Iniciar Sessão', ['class' => 'th-btn-primary', 'name' => 'login-button']) ?>

                    <?php ActiveForm::end(); ?>
                </div>
            </div>
        </div>
    </div>
</div>
