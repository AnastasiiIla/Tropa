<?php

use yii\helpers\Html;

$this->title = 'Регистрация';

?>

<div class="user-create">

    <div class="row justify-content-center">

        <div class="col-lg-6 col-md-8">

            <div class="bg-white rounded-4 shadow-sm p-4 p-md-5 mt-5 mb-5">

                <h1 class="text-center fs-1 mb-3">
                    Регистрация
                </h1>

                <p class="text-center text-secondary mb-4">
                    Создайте аккаунт, чтобы арендовать
                    электровелосипеды и управлять своими заявками.
                </p>

                <?= $this->render('_form', [
                    'model' => $model
                ]) ?>

                <hr class="my-4">

                <div class="text-center">

                    <span>Уже есть аккаунт?</span>

                    <?= Html::a(
                        'Войти',
                        ['/site/login'],
                        ['class' => 'text-success fw-bold']
                    ) ?>

                </div>

            </div>

        </div>

    </div>

</div>