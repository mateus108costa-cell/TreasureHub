<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Iniciar Sessão - TreasureHub';
?>

<section class="th-auth-section">
    <div class="container">
        <div class="row align-items-stretch justify-content-center">
            <!-- Cartão Lateral Azul-Marinho e Dourado -->
            <div class="col-lg-5 col-md-6 mb-4 mb-md-0">
                <div class="th-auth-card-left">
                    <div>
                        <i class="fas fa-gem mb-3" style="font-size: 38px; color: #D4AF37;"></i>
                        <h2>Novo no TreasureHub?</h2>
                        <p>Cria a tua conta de colecionador para explorares peças únicas certificadas, submeteres antiguidades para avaliação e gerires a tua coleção.</p>
                        <?= Html::a('Criar Conta', ['site/signup'], ['class' => 'th-btn-outline-gold']) ?>
                    </div>
                </div>
            </div>

            <!-- Formulário de Login -->
            <div class="col-lg-5 col-md-6">
                <div class="th-auth-card-right">
                    <h3>Bem-vindo de volta</h3>
                    <p class="th-auth-subtitle">Introduz as tuas credenciais para acederes à tua conta.</p>
                    
                    <?php $form = ActiveForm::begin(['id' => 'login-form']); ?>

                        <div class="form-group mb-3">
                            <?= $form->field($model, 'username')->textInput([
                                'autofocus' => true,
                                'class' => 'form-control th-input',
                                'placeholder' => 'Nome de Utilizador'
                            ])->label(false) ?>
                        </div>

                        <div class="form-group mb-3">
                            <?= $form->field($model, 'password')->passwordInput([
                                'class' => 'form-control th-input',
                                'placeholder' => 'Palavra-passe'
                            ])->label(false) ?>
                        </div>

                        <div class="form-group d-flex justify-content-between align-items-center mb-3">
                            <?= $form->field($model, 'rememberMe')->checkbox(['label' => 'Lembrar-me']) ?>
                        </div>

                        <div class="form-group mb-0">
                            <?= Html::submitButton('Iniciar Sessão', ['class' => 'th-btn-primary', 'name' => 'login-button']) ?>
                        </div>

                    <?php ActiveForm::end(); ?>
                </div>
            </div>
        </div>
    </div>
</section>