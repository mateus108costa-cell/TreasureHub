<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Iniciar Sessão - TreasureHub';
?>
<style>
    .th-auth-section {
        background-color: #F6F2E9; /* Fundo creme igual aos mockups da app móvel */
        padding: 70px 0;
        min-height: 75vh;
        display: flex;
        align-items: center;
    }
    .th-auth-card-left {
        background: linear-gradient(145deg, #0B192C 0%, #132A46 100%);
        border-radius: 12px;
        padding: 60px 45px;
        color: #FFFFFF;
        box-shadow: 0 15px 35px rgba(11, 25, 44, 0.15);
        border: 1px solid rgba(212, 175, 55, 0.25);
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: center;
        text-align: center;
    }
    .th-auth-card-left h2 {
        color: #FFFFFF;
        font-weight: 700;
        margin-bottom: 18px;
    }
    .th-auth-card-left p {
        color: #CBD5E1;
        margin-bottom: 30px;
        line-height: 1.7;
    }
    .th-btn-outline-gold {
        border: 2px solid #D4AF37;
        color: #D4AF37;
        background: transparent;
        padding: 12px 32px;
        border-radius: 30px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-size: 13px;
        transition: all 0.3s ease;
        display: inline-block;
    }
    .th-btn-outline-gold:hover {
        background-color: #D4AF37;
        color: #0B192C;
        text-decoration: none;
    }
    .th-auth-card-right {
        background-color: #FFFFFF;
        border-radius: 12px;
        padding: 55px 45px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        border: 1px solid #EAE4D7;
    }
    .th-auth-card-right h3 {
        color: #0B192C;
        font-weight: 700;
        margin-bottom: 10px;
    }
    .th-auth-subtitle {
        color: #64748B;
        font-size: 14px;
        margin-bottom: 30px;
    }
    .th-input {
        border: 1px solid #DCD6C8 !important;
        border-radius: 8px !important;
        padding: 12px 16px !important;
        height: auto !important;
        background-color: #FAF8F5 !important;
        color: #0B192C !important;
        transition: border-color 0.2s ease;
    }
    .th-input:focus {
        border-color: #D4AF37 !important;
        background-color: #FFFFFF !important;
        box-shadow: 0 0 0 3px rgba(212, 175, 55, 0.15) !important;
    }
    .th-btn-primary {
        background: linear-gradient(135deg, #0B192C 0%, #163052 100%);
        color: #D4AF37;
        border: 1px solid #0B192C;
        width: 100%;
        padding: 14px;
        border-radius: 30px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-size: 14px;
        cursor: pointer;
        transition: all 0.3s ease;
        margin-top: 10px;
    }
    .th-btn-primary:hover {
        background: linear-gradient(135deg, #D4AF37 0%, #B89028 100%);
        color: #0B192C;
        border-color: #D4AF37;
    }
</style>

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