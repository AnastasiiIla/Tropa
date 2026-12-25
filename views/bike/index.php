<?php

use yii\helpers\Html;
use yii\bootstrap5\LinkPager;

$this->title = 'Управление велосипедами';

?>

<div class="bike-index">

    <h1>
        <?= Html::encode($this->title) ?>
    </h1>

    <p class="text-secondary mb-4">

        Управляйте каталогом электровелосипедов,
        изменяйте их характеристики и отслеживайте
        доступность для аренды.

    </p>

    <div class="bg-white rounded-4 shadow-sm p-4">

        <div class="d-flex justify-content-between
                    align-items-center flex-wrap gap-3 mb-4">

            <h3 class="m-0">

                Электровелосипеды

            </h3>

            <span class="badge bg-success rounded-pill px-3 py-2">

                Всего: <?= $dataProvider->getTotalCount() ?>

            </span>

            <?= Html::a(
                '+ Добавить велосипед',
                ['create'],
                [
                    'class' => 'btn btn-warning rounded-pill px-4 fw-bold'
                ]
            ) ?>

        </div>

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead class="table-light">

                    <tr>

                        <th>ID</th>

                        <th>Фотография</th>

                        <th>Название</th>

                        <th>Тип</th>

                        <th>Статус</th>

                        <th>Действия</th>

                    </tr>

                </thead>

                <tbody>

                    <?php foreach ($dataProvider->getModels() as $bike): ?>

                        <tr>

                            <td>

                                <?= (int) $bike->id ?>

                            </td>

                            <td>

                                <?php if (!empty($bike->image)): ?>

                                    <?= Html::img(
                                        '@web/' . ltrim($bike->image, '/'),
                                        [
                                            'alt' => $bike->name,
                                            'width' => 100,
                                            'class' => 'rounded-3'
                                        ]
                                    ) ?>

                                <?php else: ?>

                                    Нет фотографии

                                <?php endif; ?>

                            </td>

                            <td>

                                <strong>

                                    <?= Html::encode($bike->name) ?>

                                </strong>

                            </td>

                            <td>

                                <?= Html::encode($bike->type->type) ?>

                            </td>

                            <td>

                                <?php if ((int) $bike->status_id === 1): ?>

                                    <span class="badge bg-success">

                                        <?= Html::encode($bike->status->status) ?>

                                    </span>

                                <?php elseif ((int) $bike->status_id === 2): ?>

                                    <span class="badge bg-primary">

                                        <?= Html::encode($bike->status->status) ?>

                                    </span>

                                <?php elseif ((int) $bike->status_id === 3): ?>

                                    <span class="badge bg-danger">

                                        <?= Html::encode($bike->status->status) ?>

                                    </span>

                                <?php else: ?>

                                    <span class="badge bg-warning text-dark">

                                        <?= Html::encode($bike->status->status) ?>

                                    </span>

                                <?php endif; ?>

                            </td>

                            <td>

                                <div class="d-flex flex-wrap gap-2">

                                    <?= Html::a(
                                        'Просмотр',
                                        [
                                            'view',
                                            'id' => $bike->id
                                        ],
                                        [
                                            'class' => 'btn btn-sm btn-success rounded-pill px-3'
                                        ]
                                    ) ?>

                                    <?= Html::a(
                                        'Изменить',
                                        [
                                            'update',
                                            'id' => $bike->id
                                        ],
                                        [
                                            'class' => 'btn btn-sm btn-outline-success rounded-pill px-3'
                                        ]
                                    ) ?>

                                    <?= Html::a(
                                        'Удалить',
                                        [
                                            'delete',
                                            'id' => $bike->id
                                        ],
                                        [
                                            'class' => 'btn btn-sm btn-outline-danger rounded-pill px-3',

                                            'data' => [
                                                'confirm' => 'Вы уверены, что хотите удалить велосипед?',
                                                'method' => 'post',
                                            ],
                                        ]
                                    ) ?>

                                </div>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

        <?php if ($dataProvider->getTotalCount() === 0): ?>

            <p class="text-center text-secondary">

                В каталоге пока нет велосипедов.

            </p>

        <?php endif; ?>

        <div class="d-flex justify-content-center mt-4">

            <?= LinkPager::widget([
                'pagination' => $dataProvider->pagination
            ]) ?>

        </div>

    </div>

</div>
