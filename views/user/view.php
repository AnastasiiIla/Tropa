<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

$this->title = 'Информация о пользователе';

?>

<div class="user-view">

    <div class="row justify-content-center">

        <div class="col-lg-8">

            <div class="bg-white rounded-4 shadow-sm p-4 p-md-5 mt-5 mb-5">

                <h1 class="text-center fs-2 mb-4">

                    <?= Html::encode($this->title) ?>

                </h1>

                <?= DetailView::widget([

                    'model' => $model,

                    'options' => [
                        'class' => 'table table-bordered align-middle'
                    ],

                    'attributes' => [

                        [
                            'attribute' => 'id',
                            'label' => 'Номер пользователя',
                        ],

                        [
                            'attribute' => 'email',
                            'label' => 'Электронная почта',
                        ],

                        [
                            'attribute' => 'phone',
                            'label' => 'Номер телефона',
                        ],

                        [
                            'attribute' => 'role_id',
                            'label' => 'Роль пользователя',
                            'value' => $model->role->name,
                        ],

                    ],

                ]) ?>

                <div class="d-flex justify-content-center
                            flex-wrap gap-3 mt-4">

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

                    <?php if ((int) $model->id !== (int) Yii::$app->user->id): ?>

                        <?= Html::a(
                            'Удалить',
                            [
                                'delete',
                                'id' => $model->id
                            ],
                            [
                                'class' => 'btn btn-outline-danger rounded-pill px-4',

                                'data' => [
                                    'confirm' => 'Удалить этого пользователя?',
                                    'method' => 'post',
                                ],
                            ]
                        ) ?>

                    <?php endif; ?>

                </div>

                <div class="text-center mt-4">

                    <?= Html::a(
                        'Вернуться к списку пользователей',
                        ['index'],
                        [
                            'class' => 'text-success fw-bold'
                        ]
                    ) ?>

                </div>

            </div>

        </div>

    </div>

</div>
