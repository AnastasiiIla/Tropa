<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

$this->title = 'Заявка №' . $model->id;

?>

<div class="rental-view">

    <div class="row justify-content-center">

        <div class="col-lg-8">

            <div class="bg-white rounded-4 shadow-sm p-4 p-md-5 mt-5 mb-5">

                <h1 class="text-center fs-1 mb-4">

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
                            'label' => 'Номер заявки',
                        ],

                        [
                            'attribute' => 'user_id',
                            'label' => 'Пользователь',
                            'value' => $model->user->email,
                        ],

                        [
                            'attribute' => 'bike_id',
                            'label' => 'Электровелосипед',
                            'value' => $model->bike->name,
                        ],

                        [
                            'attribute' => 'start_time',
                            'label' => 'Начало аренды',
                            'value' => date(
                                'd.m.Y H:i',
                                strtotime($model->start_time)
                            ),
                        ],

                        [
                            'attribute' => 'end_time',
                            'label' => 'Окончание аренды',
                            'value' => date(
                                'd.m.Y H:i',
                                strtotime($model->end_time)
                            ),
                        ],

                        [
                            'attribute' => 'status_id',
                            'label' => 'Статус аренды',
                            'value' => $model->status->status,
                        ],

                    ],

                ]) ?>

                <?php if ($isAdmin || (int) $model->status_id === 1): ?>

                    <div class="d-flex flex-wrap gap-3 justify-content-center mt-4">

                        <?= Html::a(
                            'Редактировать',
                            ['update', 'id' => $model->id],
                            [
                                'class' => 'btn btn-warning rounded-pill px-4'
                            ]
                        ) ?>

                        <?= Html::a(
                            'Удалить заявку',
                            ['delete', 'id' => $model->id],
                            [
                                'class' => 'btn btn-outline-danger rounded-pill px-4',

                                'data' => [
                                    'confirm' => 'Вы уверены, что хотите удалить заявку?',
                                    'method' => 'post',
                                ],
                            ]
                        ) ?>

                    </div>

                <?php endif; ?>

                <div class="text-center mt-4">

                    <?= Html::a(
                        'Перейти к заявкам',
                        ['index'],
                        ['class' => 'text-success fw-bold']
                    ) ?>

                </div>

            </div>

        </div>

    </div>

</div>
