<?php

use yii\helpers\Html;
use yii\bootstrap5\LinkPager;

if ($isAdmin) {

    $this->title = 'Все заявки';

} else {

    $this->title = 'Мои заявки';
}

?>

<div class="rental-index">

    <div class="d-flex flex-wrap justify-content-between
                align-items-center mb-4">

        <div>

            <h1>
                <?= Html::encode($this->title) ?>
            </h1>

            <p class="text-secondary">

                <?= Html::encode(Yii::$app->user->identity->email) ?>

            </p>

        </div>

        <?= Html::a(
            '+ Новая заявка',
            ['/ride/catalog'],
            [
                'class' => 'action'
            ]
        ) ?>

    </div>

    <?php if ($dataProvider->getTotalCount() === 0): ?>

        <div class="bg-white rounded-4 shadow-sm p-5 text-center">

            <h2 class="fs-2 mb-3">
                Заявок пока нет
            </h2>

            <p class="text-secondary mb-4">

                Выберите электровелосипед и оформите
                свою первую заявку на аренду.

            </p>

            <?= Html::a(
                'Перейти в каталог →',
                ['/ride/catalog'],
                [
                    'class' => 'action'
                ]
            ) ?>

        </div>

    <?php endif; ?>

    <?php foreach ($dataProvider->getModels() as $rental): ?>

        <div class="bg-white rounded-4 shadow-sm p-4 mb-4">

            <div class="row align-items-center gy-3">

                <div class="col-lg-4">

                    <div class="photo">

                        <?php if (!empty($rental->bike->image)): ?>

                            <?= Html::img(
                                '@web/' . ltrim($rental->bike->image, '/'),
                                [
                                    'alt' => $rental->bike->name
                                ]
                            ) ?>

                        <?php else: ?>

                            <?= Html::img(
                                '@web/images/ride.jpg',
                                [
                                    'alt' => 'Электровелосипед'
                                ]
                            ) ?>

                        <?php endif; ?>

                    </div>

                </div>

                <div class="col-lg-5">

                    <p class="text-secondary mb-1">

                        Заявка №<?= (int) $rental->id ?>

                    </p>

                    <h3 class="mt-2 mb-3">

                        <?= Html::encode($rental->bike->name) ?>

                    </h3>

                    <?php if ($isAdmin): ?>

                        <p>

                            <strong>Пользователь:</strong>

                            <?= Html::encode($rental->user->email) ?>

                        </p>

                    <?php endif; ?>

                    <p class="mb-2">

                        <strong>Начало аренды:</strong>

                        <?= date(
                            'd.m.Y H:i',
                            strtotime($rental->start_time)
                        ) ?>

                    </p>

                    <p class="mb-2">

                        <strong>Окончание аренды:</strong>

                        <?= date(
                            'd.m.Y H:i',
                            strtotime($rental->end_time)
                        ) ?>

                    </p>

                    <p class="mb-2">

                        <strong>Статус:</strong>

                        <?php if ((int) $rental->status_id === 1): ?>

                            <span class="badge bg-warning text-dark">

                                <?= Html::encode($rental->status->status) ?>

                            </span>

                        <?php elseif ((int) $rental->status_id === 2): ?>

                            <span class="badge bg-success">

                                <?= Html::encode($rental->status->status) ?>

                            </span>

                        <?php elseif ((int) $rental->status_id === 3): ?>

                            <span class="badge bg-primary">

                                <?= Html::encode($rental->status->status) ?>

                            </span>

                        <?php elseif ((int) $rental->status_id === 4): ?>

                            <span class="badge bg-secondary">

                                <?= Html::encode($rental->status->status) ?>

                            </span>

                        <?php else: ?>

                            <span class="badge bg-danger">

                                <?= Html::encode($rental->status->status) ?>

                            </span>

                        <?php endif; ?>

                    </p>

                </div>

                <div class="col-lg-3">

                    <div class="d-grid gap-2">

                        <?= Html::a(
                            'Подробнее',
                            [
                                'view',
                                'id' => $rental->id
                            ],
                            [
                                'class' => 'btn btn-success rounded-pill'
                            ]
                        ) ?>

                        <?php if ($isAdmin || (int) $rental->status_id === 1): ?>

                            <?= Html::a(
                                'Редактировать',
                                [
                                    'update',
                                    'id' => $rental->id
                                ],
                                [
                                    'class' => 'btn btn-outline-success rounded-pill'
                                ]
                            ) ?>

                            <?= Html::a(
                                'Удалить',
                                [
                                    'delete',
                                    'id' => $rental->id
                                ],
                                [
                                    'class' => 'btn btn-outline-danger rounded-pill',

                                    'data' => [
                                        'confirm' => 'Вы уверены, что хотите удалить заявку?',
                                        'method' => 'post',
                                    ],
                                ]
                            ) ?>

                        <?php endif; ?>

                    </div>

                </div>

            </div>

        </div>

    <?php endforeach; ?>

    <div class="d-flex justify-content-center mt-4">

        <?= LinkPager::widget([
            'pagination' => $dataProvider->pagination
        ]) ?>

    </div>

</div>
