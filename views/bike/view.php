<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

$this->title = $model->name;

?>

<div class="bike-view">

    <div class="bg-white rounded-4 shadow-sm p-4 p-md-5 mt-5 mb-5">

        <div class="row align-items-center gy-4">

            <div class="col-lg-6">

                <div class="photo">

                    <?php if (!empty($model->image)): ?>

                        <?= Html::img(
                            '@web/' . ltrim($model->image, '/'),
                            [
                                'alt' => $model->name,
                                'class' => 'img-fluid rounded-4'
                            ]
                        ) ?>

                    <?php else: ?>

                        <?= Html::img(
                            '@web/images/ride.jpg',
                            [
                                'alt' => 'Электровелосипед',
                                'class' => 'img-fluid rounded-4'
                            ]
                        ) ?>

                    <?php endif; ?>

                </div>

            </div>

            <div class="col-lg-6">

                <p class="text-secondary mb-2">

                    Электровелосипед №<?= (int) $model->id ?>

                </p>

                <h1 class="fs-1 mt-2 mb-4">

                    <?= Html::encode($this->title) ?>

                </h1>

                <?= DetailView::widget([

                    'model' => $model,

                    'options' => [
                        'class' => 'table table-bordered align-middle'
                    ],

                    'attributes' => [

                        [
                            'attribute' => 'name',
                            'label' => 'Название',
                        ],

                        [
                            'attribute' => 'type_id',
                            'label' => 'Тип велосипеда',
                            'value' => $model->type->type,
                        ],

                        [
                            'label' => 'Описание типа',
                            'value' => $model->type->description
                                ?: 'Описание отсутствует',
                        ],

                        [
                            'attribute' => 'status_id',
                            'label' => 'Статус велосипеда',
                            'value' => $model->status->status,
                        ],

                    ],

                ]) ?>

                <div class="d-flex flex-wrap gap-3 mt-4">

                    <?= Html::a(
                        'Редактировать',
                        [
                            'update',
                            'id' => $model->id
                        ],
                        [
                            'class' => 'btn btn-warning rounded-pill px-4'
                        ]
                    ) ?>

                    <?= Html::a(
                        'Удалить',
                        [
                            'delete',
                            'id' => $model->id
                        ],
                        [
                            'class' => 'btn btn-outline-danger rounded-pill px-4',

                            'data' => [
                                'confirm' => 'Удалить этот велосипед?',
                                'method' => 'post',
                            ],
                        ]
                    ) ?>

                </div>

            </div>

        </div>

        <hr class="my-4">

        <div class="text-center">

            <?= Html::a(
                'Вернуться к списку велосипедов',
                ['index'],
                [
                    'class' => 'text-success fw-bold'
                ]
            ) ?>

        </div>

    </div>

</div>
