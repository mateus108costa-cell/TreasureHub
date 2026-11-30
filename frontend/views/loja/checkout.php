<?php
/** @var yii\web\View $this */
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Product Checkout - Aranoz';
?>

<!-- breadcrumb start-->
<section class="breadcrumb breadcrumb_bg">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="breadcrumb_iner">
                    <div class="breadcrumb_iner_item">
                        <h2>Product Checkout</h2>
                        <p>Home <span>-</span> Checkout</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- breadcrumb end-->

<!--================Checkout Area =================-->
<section class="checkout_area padding_top">
    <div class="container">
        <div class="returning_customer">
            <div class="check_title">
                <h2>
                    Returning Customer?
                    <a href="<?= Url::to(['site/login']) ?>">Click here to login</a>
                </h2>
            </div>
            <p>
                If you have shopped with us before, please enter your details in the
                boxes below. If you are a new customer, please proceed to the
                Billing & Shipping section.
            </p>

            <?php $form = \yii\widgets\ActiveForm::begin([
                'id' => 'login-checkout-form',
                'options' => ['class' => 'row contact_form'],
            ]); ?>
            <div class="col-md-6 form-group p_star">
                <input type="text" class="form-control" id="name" name="name" placeholder="Username or Email" />
            </div>
            <div class="col-md-6 form-group p_star">
                <input type="password" class="form-control" id="password" name="password" placeholder="Password" />
            </div>
            <div class="col-md-12 form-group">
                <button type="submit" class="btn_3">log in</button>
                <div class="creat_account">
                    <input type="checkbox" id="f-option" name="selector" />
                    <label for="f-option">Remember me</label>
                </div>
                <a class="lost_pass" href="#">Lost your password?</a>
            </div>
            <?php \yii\widgets\ActiveForm::end(); ?>
        </div>

        <div class="cupon_area">
            <div class="check_title">
                <h2>
                    Have a coupon?
                    <a href="#">Click here to enter your code</a>
                </h2>
            </div>
            <input type="text" placeholder="Enter coupon code" />
            <a class="tp_btn" href="#">Apply Coupon</a>
        </div>

        <div class="billing_details">
            <div class="row">
                <div class="col-lg-8">
                    <h3>Billing Details</h3>

                    <?php $formBilling = \yii\widgets\ActiveForm::begin([
                        'id' => 'billing-form',
                        'options' => ['class' => 'row contact_form'],
                    ]); ?>
                    <div class="col-md-6 form-group p_star">
                        <input type="text" class="form-control" id="first" name="first_name" placeholder="First name" />
                    </div>
                    <div class="col-md-6 form-group p_star">
                        <input type="text" class="form-control" id="last" name="last_name" placeholder="Last name" />
                    </div>
                    <div class="col-md-12 form-group">
                        <input type="text" class="form-control" id="company" name="company"
                            placeholder="Company name" />
                    </div>
                    <div class="col-md-6 form-group p_star">
                        <input type="text" class="form-control" id="number" name="phone" placeholder="Phone number" />
                    </div>
                    <div class="col-md-6 form-group p_star">
                        <input type="email" class="form-control" id="email" name="email" placeholder="Email Address" />
                    </div>
                    <div class="col-md-12 form-group p_star">
                        <input type="text" class="form-control" id="add1" name="add1" placeholder="Address line 01" />
                    </div>
                    <div class="col-md-12 form-group p_star">
                        <input type="text" class="form-control" id="add2" name="add2" placeholder="Address line 02" />
                    </div>
                    <div class="col-md-12 form-group p_star">
                        <input type="text" class="form-control" id="city" name="city" placeholder="Town/City" />
                    </div>
                    <div class="col-md-12 form-group">
                        <input type="text" class="form-control" id="zip" name="zip" placeholder="Postcode/ZIP" />
                    </div>
                    <div class="col-md-12 form-group">
                        <div class="creat_account">
                            <input type="checkbox" id="f-option2" name="create_account" />
                            <label for="f-option2">Create an account?</label>
                        </div>
                    </div>
                    <div class="col-md-12 form-group">
                        <div class="creat_account">
                            <h3>Shipping Details</h3>
                            <input type="checkbox" id="f-option3" name="ship_different" />
                            <label for="f-option3">Ship to a different address?</label>
                        </div>
                        <textarea class="form-control" name="message" id="message" rows="1"
                            placeholder="Order Notes"></textarea>
                    </div>
                    <?php \yii\widgets\ActiveForm::end(); ?>
                </div>

                <div class="col-lg-4">
                    <div class="order_box">
                        <h2>Your Order</h2>
                        <ul class="list">
                            <li>
                                <a href="#">Product <span>Total</span></a>
                            </li>
                            <li>
                                <a href="#">Fresh Blackberry <span class="middle">x 02</span> <span
                                        class="last">$720.00</span></a>
                            </li>
                            <li>
                                <a href="#">Fresh Tomatoes <span class="middle">x 02</span> <span
                                        class="last">$720.00</span></a>
                            </li>
                            <li>
                                <a href="#">Fresh Brocoli <span class="middle">x 02</span> <span
                                        class="last">$720.00</span></a>
                            </li>
                        </ul>
                        <ul class="list list_2">
                            <li>
                                <a href="#">Subtotal <span>$2160.00</span></a>
                            </li>
                            <li>
                                <a href="#">Shipping <span>Flat rate: $50.00</span></a>
                            </li>
                            <li>
                                <a href="#">Total <span>$2210.00</span></a>
                            </li>
                        </ul>
                        <div class="payment_item">
                            <div class="radion_btn">
                                <input type="radio" id="f-option5" name="payment_method" />
                                <label for="f-option5">Check payments</label>
                                <div class="check"></div>
                            </div>
                            <p>Please send a check to Store Name, Store Street, Store Town, Store State / County, Store
                                Postcode.</p>
                        </div>
                        <div class="payment_item active">
                            <div class="radion_btn">
                                <input type="radio" id="f-option6" name="payment_method" />
                                <label for="f-option6">Paypal </label>
                                <img src="<?= Yii::getAlias('@web') ?>/loja/img/product/single-product/card.jpg"
                                    alt="" />
                                <div class="check"></div>
                            </div>
                            <p>Please send a check to Store Name, Store Street, Store Town, Store State / County, Store
                                Postcode.</p>
                        </div>
                        <div class="creat_account">
                            <input type="checkbox" id="f-option4" name="terms" />
                            <label for="f-option4">I’ve read and accept the </label>
                            <a href="#">terms & conditions*</a>
                        </div>
                        <a class="btn_3" href="#">Proceed to Paypal</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!--================End Checkout Area =================-->