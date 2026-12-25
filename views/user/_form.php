<?php

use yii\helpers\Html;
use yii\bootstrap5\ActiveForm;

?>

<div class="user-form">

    <?php $form = ActiveForm::begin([

        'id' => 'user-form',

        'options' => [
            'novalidate' => true
        ]

    ]); ?>

    <div class="mb-4">

        <?= $form->field($model, 'email')->input('email', [

            'class' => 'form-control rounded-3 py-2',

            'placeholder' => 'Введите электронную почту',

            'maxlength' => 255

        ])->label('Электронная почта') ?>

    </div>

    <?php if ($model->isNewRecord): ?>

        <div class="mb-4">

            <?= $form->field($model, 'password_hash')->passwordInput([

                'class' => 'form-control rounded-3 py-2',

                'placeholder' => 'Придумайте пароль',

                'autocomplete' => 'new-password',

                'value' => ''

            ])->label('Пароль') ?>

            <small class="text-secondary">

                Пароль должен содержать не менее 6 символов.

            </small>

        </div>

    <?php endif; ?>

    <div class="mb-4">

        <?= $form->field($model, 'phone')->input('tel', [

            'class' => 'form-control rounded-3 py-2',

            'placeholder' => '+7 (999) 999-99-99',

            'maxlength' => 20

        ])->label('Номер телефона') ?>

    </div>

    <?php if (!$model->isNewRecord): ?>

        <div class="mb-4">

            <?= $form->field($model, 'role_id')->dropDownList(

                $roles,

                [
                    'prompt' => 'Выберите роль пользователя',

                    'class' => 'form-select rounded-3 py-2',

                    'disabled' => (int) $model->id ===
                        (int) Yii::$app->user->id
                ]

            )->label('Роль пользователя') ?>

            <?php if ((int) $model->id === (int) Yii::$app->user->id): ?>

                <small class="text-secondary">

                    Изменение собственной роли недоступно.

                </small>

            <?php endif; ?>

        </div>

    <?php endif; ?>

    <div class="d-grid mt-4">

        <?= Html::submitButton(

            $model->isNewRecord
                ? 'Зарегистрироваться'
                : 'Сохранить изменения',

            [
                'class' => 'btn btn-warning rounded-pill py-3 fw-bold'
            ]
        ) ?>

    </div>

    <?php if (!$model->isNewRecord): ?>

        <div class="text-center mt-4">

            <?= Html::a(
                'Вернуться к списку пользователей',
                ['index'],
                [
                    'class' => 'text-success fw-bold'
                ]
            ) ?>

        </div>

    <?php endif; ?>

    <?php ActiveForm::end(); ?>

</div>