<?php

use yii\helpers\Html;
use yii\bootstrap5\LinkPager;

$this->title = $title;

?>

<div class="directory-index">

    <h1>

        <?= Html::encode($this->title) ?>

    </h1>

    <p class="text-secondary mb-4">

        Просмотр и управление записями справочника.

    </p>

    <div class="bg-white rounded-4 shadow-sm p-4">

        <div class="d-flex justify-content-between
                    align-items-center flex-wrap gap-3 mb-4">

            <h3 class="m-0">

                Список записей

            </h3>

            <span class="badge bg-success rounded-pill px-3 py-2">

                Всего: <?= $dataProvider->getTotalCount() ?>

            </span>

            <?= Html::a(
                '+ Добавить запись',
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

                        <th>
                            <?= Html::encode($fieldLabel) ?>
                        </th>

                        <?php if ($hasDescription): ?>

                            <th>Описание</th>

                        <?php endif; ?>

                        <th>Действия</th>

                    </tr>

                </thead>

                <tbody>

                    <?php foreach ($dataProvider->getModels() as $item): ?>

                        <tr>

                            <td>

                                <?= (int) $item->id ?>

                            </td>

                            <td>

                                <strong>

                                    <?= Html::encode($item->$field) ?>

                                </strong>

                            </td>

                            <?php if ($hasDescription): ?>

                                <td>

                                    <?= Html::encode(
                                        $item->description ?: 'Описание отсутствует'
                                    ) ?>

                                </td>

                            <?php endif; ?>

                            <td>

                                <div class="d-flex flex-wrap gap-2">

                                    <?= Html::a(
                                        'Просмотр',
                                        [
                                            'view',
                                            'id' => $item->id
                                        ],
                                        [
                                            'class' => 'btn btn-sm btn-success rounded-pill px-3'
                                        ]
                                    ) ?>

                                    <?php if (!in_array((int) $item->id, $protectedIds, true)): ?>

                                        <?= Html::a(
                                            'Изменить',
                                            [
                                                'update',
                                                'id' => $item->id
                                            ],
                                            [
                                                'class' => 'btn btn-sm btn-outline-success rounded-pill px-3'
                                            ]
                                        ) ?>

                                        <?= Html::a(
                                            'Удалить',
                                            [
                                                'delete',
                                                'id' => $item->id
                                            ],
                                            [
                                                'class' => 'btn btn-sm btn-outline-danger rounded-pill px-3',

                                                'data' => [
                                                    'confirm' => 'Вы уверены, что хотите удалить запись?',
                                                    'method' => 'post',
                                                ],
                                            ]
                                        ) ?>

                                    <?php else: ?>

                                        <span class="badge bg-secondary align-self-center">

                                            Системная роль

                                        </span>

                                    <?php endif; ?>

                                </div>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

        <?php if ($dataProvider->getTotalCount() === 0): ?>

            <p class="text-center text-secondary">

                В справочнике пока нет записей.

            </p>

        <?php endif; ?>

        <div class="d-flex justify-content-center mt-4">

            <?= LinkPager::widget([
                'pagination' => $dataProvider->pagination
            ]) ?>

        </div>

    </div>

    <div class="text-center mt-5">

        <?= Html::a(
            'Вернуться в панель администратора',
            ['/admin/index'],
            [
                'class' => 'btn btn-outline-success rounded-pill px-4 py-2'
            ]
        ) ?>

    </div>

</div>