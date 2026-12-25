<?php

use yii\helpers\Html;
use yii\bootstrap5\ActiveForm;

?>

<div class="bike-form">

    <?php $form = ActiveForm::begin([
        'id' => 'bike-form',
        'options' => [
            'novalidate' => true
        ]
    ]); ?>

    <div class="mb-4">

        <?= $form->field($model, 'name')->textInput([

            'class' => 'form-control rounded-3 py-2',

            'placeholder' => 'Введите название велосипеда',

            'maxlength' => 255

        ])->label('Название электровелосипеда') ?>

    </div>

    <div class="mb-4">

        <?= $form->field($model, 'type_id')->dropDownList(

            $types,

            [
                'prompt' => 'Выберите тип велосипеда',
                'class' => 'form-select rounded-3 py-2'
            ]

        )->label('Тип электровелосипеда') ?>

    </div>

    <div class="mb-4">

        <?= $form->field($model, 'status_id')->dropDownList(

            $statuses,

            [
                'prompt' => 'Выберите статус велосипеда',
                'class' => 'form-select rounded-3 py-2'
            ]

        )->label('Статус велосипеда') ?>

    </div>

    <div class="mb-4">

        <?= $form->field($model, 'image')->textInput([

            'class' => 'form-control rounded-3 py-2',

            'placeholder' => 'images/ride.jpg',

            'maxlength' => 255

        ])->label('Путь к изображению') ?>

        <small class="text-secondary">

            Укажите путь к фотографии из папки images.

        </small>

    </div>

    <?php if (!empty($model->image)): ?>

        <div class="mb-4">

            <p class="fw-bold">
                Текущее изображение
            </p>

            <?= Html::img(
                '@web/' . ltrim($model->image, '/'),
                [
                    'class' => 'img-fluid rounded-4',
                    'alt' => $model->name
                ]
            ) ?>

        </div>

    <?php endif; ?>

    <div class="d-grid mt-4">

        <?= Html::submitButton(

            $model->isNewRecord
                ? 'Добавить велосипед'
                : 'Сохранить изменения',

            [
                'class' => 'btn btn-warning rounded-pill py-3 fw-bold'
            ]
        ) ?>

    </div>

    <div class="text-center mt-4">

        <?= Html::a(
            'Вернуться к списку велосипедов',
            ['index'],
            [
                'class' => 'text-success fw-bold'
            ]
        ) ?>

    </div>

    <?php ActiveForm::end(); ?>

</div>
