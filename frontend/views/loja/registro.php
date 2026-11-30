<?php

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var \frontend\models\SignupForm $model */

use yii\bootstrap5\Html;
use yii\bootstrap5\ActiveForm;

$this->title = 'Registo';
$this->params['breadcrumbs'][] = $this->title;
?>
<!-- breadcrumb start-->
<section class="breadcrumb breadcrumb_bg">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="breadcrumb_iner">
                    <div class="breadcrumb_iner_item">
                        <h2>Criar Conta</h2>
                        <p>Home <span>-</span> Registo</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- breadcrumb start-->

<!--================login_part Area =================-->
<section class="login_part padding_top">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 col-md-6">
                <div class="login_part_text text-center">
                    <div class="login_part_text_iner">
                        <h2>Já tem conta?</h2>
                        <p>Se já é membro da nossa comunidade, inicie sessão para aceder às suas encomendas.</p>
                        <?= Html::a('Iniciar Sessão', ['site/login'], ['class' => 'btn_3']) ?>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 col-md-6">
                <div class="login_part_form">
                    <div class="login_part_form_iner">
                        <h3>Registe-se agora <br> para começar a comprar</h3>
                        
                        <?php $form = ActiveForm::begin([
                            'id' => 'form-signup',
                            'options' => ['class' => 'row contact_form']
                        ]); ?>

                            <div class="col-md-12 form-group p_star">
                                <?= $form->field($model, 'username')->textInput([
                                    'autofocus' => true,
                                    'class' => 'form-control',
                                    'placeholder' => 'Nome de Utilizador'
                                ])->label(false) ?>
                            </div>

                            <div class="col-md-12 form-group p_star">
                                <?= $form->field($model, 'email')->textInput([
                                    'class' => 'form-control',
                                    'placeholder' => 'Endereço de E-mail'
                                ])->label(false) ?>
                            </div>

                            <div class="col-md-12 form-group p_star">
                                <?= $form->field($model, 'password')->passwordInput([
                                    'class' => 'form-control',
                                    'placeholder' => 'Palavra-passe'
                                ])->label(false) ?>
                            </div>

                            <div class="col-md-12 form-group">
                                <?= Html::submitButton('Registar', [
                                    'class' => 'btn_3',
                                    'name' => 'signup-button'
                                ]) ?>
                            </div>

                        <?php ActiveForm::end(); ?>
                        
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!--================login_part end =================-->