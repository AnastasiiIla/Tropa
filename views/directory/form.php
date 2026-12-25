<?php

use yii\helpers\Html;
use yii\bootstrap5\ActiveForm;

if ($model->isNewRecord) {

    $this->title = 'Добавление записи';

} else {

    $this->title = 'Редактирование записи';
}

?>

<div class="directory-form">

    <div class="row justify-content-center">

        <div class="col-lg-7 col-md-10">

            <div class="bg-white rounded-4 shadow-sm p-4 p-md-5 mt-5 mb-5">

                <h1 class="text-center fs-2 mb-3">

                    <?= Html::encode($this->title) ?>

                </h1>

                <p class="text-center text-secondary mb-4">

                    <?= Html::encode($title) ?>

                </p>

                <?php $form = ActiveForm::begin([

                    'id' => 'directory-form',

                    'options' => [
                        'novalidate' => true
                    ]

                ]); ?>

                <div class="mb-4">

                    <?= $form->field($model, $field)->textInput([

                        'class' => 'form-control rounded-3 py-2',

                        'placeholder' => 'Введите название',

                        'maxlength' => 255

                    ])->label($fieldLabel) ?>

                </div>

                <?php if ($hasDescription): ?>

                    <div class="mb-4">

                        <?= $form->field($model, 'description')->textarea([

                            'class' => 'form-control rounded-3 py-2',

                            'rows' => 5,

                            'placeholder' => 'Введите описание'

                        ])->label('Описание') ?>

                    </div>

                <?php endif; ?>

                <div class="d-grid mt-4">

                    <?= Html::submitButton(

                        $model->isNewRecord
                            ? 'Добавить запись'
                            : 'Сохранить изменения',

                        [
                            'class' => 'btn btn-warning rounded-pill py-3 fw-bold'
                        ]
                    ) ?>

                </div>

                <div class="text-center mt-4">

                    <?= Html::a(
                        'Вернуться к справочнику',
                        ['index'],
                        [
                            'class' => 'text-success fw-bold'
                        ]
                    ) ?>

                </div>

                <?php ActiveForm::end(); ?>

            </div>

        </div>

    </div>

</div>