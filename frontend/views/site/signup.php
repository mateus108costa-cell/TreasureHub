<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Criar Conta - TreasureHub';
?>

<section class="th-auth-section">
    <div class="container">
        <div class="row align-items-stretch justify-content-center">
            <!-- Cartão Lateral Azul-Marinho e Dourado -->
            <div class="col-lg-5 col-md-6 mb-4 mb-md-0">
                <div class="th-auth-card-left">
                    <div>
                        <i class="fas fa-shield-alt mb-3" style="font-size: 38px; color: #2CB1BC;"></i>
                        <h2>Já tens conta?</h2>
                        <p>Se já fazes parte da nossa comunidade de colecionadores, inicia sessão para acompanhares as tuas peças e avaliações.</p>
                        <?= Html::a('Iniciar Sessão', ['site/login'], ['class' => 'th-btn-outline-gold']) ?>
                    </div>
                </div>
            </div>

            <!-- Formulário de Registo -->
            <div class="col-lg-5 col-md-6">
                <div class="th-auth-card-right">
                    <h3>Criar Nova Conta</h3>
                    <p class="th-auth-subtitle">Preenche os dados abaixo para te registares no TreasureHub.</p>
                    
                    <?php $form = ActiveForm::begin(['id' => 'form-signup']); ?>

                        <div class="form-group mb-3">
                            <?= $form->field($model, 'username')->textInput([
                                'autofocus' => true,
                                'class' => 'form-control th-input',
                                'placeholder' => 'Nome de Utilizador'
                            ])->label(false) ?>
                        </div>

                        <div class="form-group mb-3">
                            <?= $form->field($model, 'email')->textInput([
                                'class' => 'form-control th-input',
                                'placeholder' => 'Endereço de E-mail'
                            ])->label(false) ?>
                        </div>

                        <div class="form-group mb-3">
                            <?= $form->field($model, 'password')->passwordInput([
                                'class' => 'form-control th-input',
                                'placeholder' => 'Palavra-passe'
                            ])->label(false) ?>
                        </div>

                        <div class="form-group mb-0">
                            <?= Html::submitButton('Criar Conta', ['class' => 'th-btn-primary', 'name' => 'signup-button']) ?>
                        </div>

                    <?php ActiveForm::end(); ?>
                </div>
            </div>
        </div>
    </div>
</section>