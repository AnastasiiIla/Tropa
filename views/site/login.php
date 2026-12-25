<?php

use yii\helpers\Html;
use yii\bootstrap5\ActiveForm;

$this->title = 'Вход в аккаунт';

?>

<div class="site-login">

    <div class="row justify-content-center">

        <div class="col-lg-6 col-md-8">

            <div class="bg-white rounded-4 shadow-sm p-4 p-md-5 mt-5 mb-5">

                <h1 class="text-center fs-1 mb-3">
                    Вход в аккаунт
                </h1>

                <p class="text-center text-secondary mb-4">
                    Войдите в свой аккаунт, чтобы управлять
                    заявками и арендовать электровелосипеды.
                </p>

                <?php $form = ActiveForm::begin([
                    'id' => 'login-form',
                    'options' => [
                        'novalidate' => true
                    ]
                ]); ?>

                <div class="mb-4">

                    <?= $form->field($model, 'email')->input('email', [
                        'class' => 'form-control rounded-3 py-2',
                        'placeholder' => 'Введите электронную почту',
                        'autocomplete' => 'email'
                    ])->label('Электронная почта') ?>

                </div>

                <div class="mb-4">

                    <?= $form->field($model, 'password')->passwordInput([
                        'class' => 'form-control rounded-3 py-2',
                        'placeholder' => 'Введите пароль',
                        'autocomplete' => 'current-password',
                        'value' => ''
                    ])->label('Пароль') ?>

                </div>

                <div class="d-grid mt-4">

                    <?= Html::submitButton(
                        'Войти',
                        [
                            'class' => 'btn btn-warning rounded-pill py-3 fw-bold'
                        ]
                    ) ?>

                </div>

                <?php ActiveForm::end(); ?>

                <hr class="my-4">

                <div class="text-center">

                    <span>Ещё нет аккаунта?</span>

                    <?= Html::a(
                        'Зарегистрироваться',
                        ['/user/create'],
                        ['class' => 'text-success fw-bold']
                    ) ?>

                </div>

            </div>

        </div>

    </div>

</div>