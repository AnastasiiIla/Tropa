<?php

use yii\helpers\Html;

$this->title = 'Редактирование велосипеда';

?>

<div class="bike-update">

    <div class="row justify-content-center">

        <div class="col-lg-7 col-md-10">

            <div class="bg-white rounded-4 shadow-sm p-4 p-md-5 mt-5 mb-5">

                <h1 class="text-center fs-2 mb-3">

                    <?= Html::encode($this->title) ?>

                </h1>

                <h3 class="text-center mb-3">

                    <?= Html::encode($model->name) ?>

                </h3>

                <p class="text-center text-secondary mb-4">

                    Измените характеристики, статус или изображение
                    электровелосипеда.

                </p>

                <?= $this->render('_form', [

                    'model' => $model,

                    'types' => $types,

                    'statuses' => $statuses,

                ]) ?>

            </div>

        </div>

    </div>

</div>
