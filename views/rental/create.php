<?php

use yii\helpers\Html;
use yii\bootstrap5\ActiveForm;

?>

<div class="rental-form">

    <?php $form = ActiveForm::begin([
        'id' => 'rental-form',

        'options' => [
            'novalidate' => true
        ]
    ]); ?>

    <div class="mb-4">

        <?= $form->field($model, 'user_id')->dropDownList(
            $users,
            [
                'prompt' => 'Выберите пользователя',
                'class' => 'form-select rounded-3 py-2',
                'disabled' => !$isAdmin
            ]
        )->label('Пользователь') ?>

    </div>

    <div class="mb-4">

        <?= $form->field($model, 'bike_id')->dropDownList(
            $bikes,
            [
                'prompt' => 'Выберите электровелосипед',
                'class' => 'form-select rounded-3 py-2'
            ]
        )->label('Электровелосипед') ?>

    </div>

    <div class="mb-4">

        <?= $form->field($model, 'status_id')->dropDownList(
            $statuses,
            [
                'prompt' => 'Выберите статус аренды',
                'class' => 'form-select rounded-3 py-2',
                'disabled' => !$isAdmin
            ]
        )->label('Статус аренды') ?>

    </div>

    <div class="row">

        <div class="col-md-6 mb-4">

            <?= $form->field($model, 'start_time')->input(
                'datetime-local',
                [
                    'class' => 'form-control rounded-3 py-2',

                    'value' => $model->start_time
                        ? str_replace(' ', 'T', $model->start_time)
                        : ''
                ]
            )->label('Начало аренды') ?>

        </div>

        <div class="col-md-6 mb-4">

            <?= $form->field($model, 'end_time')->input(
                'datetime-local',
                [
                    'class' => 'form-control rounded-3 py-2',

                    'value' => $model->end_time
                        ? str_replace(' ', 'T', $model->end_time)
                        : ''
                ]
            )->label('Окончание аренды') ?>

        </div>

    </div>

    <div class="bg-light rounded-3 p-3 mb-4">

        <small class="text-secondary">

            После оформления заявка будет направлена
            администратору для подтверждения.
            В стоимость аренды входят шлем и велосипедный замок.

        </small>

    </div>

    <div class="d-grid">

        <?= Html::submitButton(
            $model->isNewRecord
                ? 'Оформить заявку'
                : 'Сохранить изменения',
            [
                'class' => 'btn btn-warning rounded-pill py-3 fw-bold'
            ]
        ) ?>

    </div>

    <div class="text-center mt-4">

        <?= Html::a(
            'Вернуться в каталог',
            ['/ride/catalog'],
            ['class' => 'text-success fw-bold']
        ) ?>

    </div>

    <?php ActiveForm::end(); ?>

</div>
