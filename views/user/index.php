<?php

use yii\helpers\Html;
use yii\bootstrap5\LinkPager;

$this->title = 'Управление пользователями';

?>

<div class="user-index">

    <h1>

        <?= Html::encode($this->title) ?>

    </h1>

    <p class="text-secondary mb-4">

        Просматривайте зарегистрированных пользователей,
        изменяйте контактные данные и управляйте
        правами доступа.

    </p>

    <div class="bg-white rounded-4 shadow-sm p-4">

        <div class="d-flex justify-content-between
                    align-items-center flex-wrap mb-4">

            <h3 class="m-0">

                Пользователи

            </h3>

            <span class="badge bg-success rounded-pill px-3 py-2">

                Всего: <?= $dataProvider->getTotalCount() ?>

            </span>

        </div>

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead class="table-light">

                    <tr>

                        <th>ID</th>

                        <th>Электронная почта</th>

                        <th>Телефон</th>

                        <th>Роль</th>

                        <th>Действия</th>

                    </tr>

                </thead>

                <tbody>

                    <?php foreach ($dataProvider->getModels() as $user): ?>

                        <tr>

                            <td>

                                <?= (int) $user->id ?>

                            </td>

                            <td>

                                <?= Html::encode($user->email) ?>

                            </td>

                            <td>

                                <?= Html::encode($user->phone) ?>

                            </td>

                            <td>

                                <?php if ((int) $user->role_id === 2): ?>

                                    <span class="badge bg-warning text-dark">

                                        <?= Html::encode($user->role->name) ?>

                                    </span>

                                <?php else: ?>

                                    <span class="badge bg-success">

                                        <?= Html::encode($user->role->name) ?>

                                    </span>

                                <?php endif; ?>

                            </td>

                            <td>

                                <div class="d-flex flex-wrap gap-2">

                                    <?= Html::a(
                                        'Просмотр',
                                        [
                                            'view',
                                            'id' => $user->id
                                        ],
                                        [
                                            'class' => 'btn btn-sm btn-success rounded-pill px-3'
                                        ]
                                    ) ?>

                                    <?= Html::a(
                                        'Изменить',
                                        [
                                            'update',
                                            'id' => $user->id
                                        ],
                                        [
                                            'class' => 'btn btn-sm btn-outline-success rounded-pill px-3'
                                        ]
                                    ) ?>

                                    <?php if ((int) $user->id !== (int) Yii::$app->user->id): ?>

                                        <?= Html::a(
                                            'Удалить',
                                            [
                                                'delete',
                                                'id' => $user->id
                                            ],
                                            [
                                                'class' => 'btn btn-sm btn-outline-danger rounded-pill px-3',

                                                'data' => [
                                                    'confirm' => 'Вы уверены, что хотите удалить пользователя?',
                                                    'method' => 'post',
                                                ],
                                            ]
                                        ) ?>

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

                Зарегистрированных пользователей пока нет.

            </p>

        <?php endif; ?>

        <div class="d-flex justify-content-center mt-4">

            <?= LinkPager::widget([
                'pagination' => $dataProvider->pagination
            ]) ?>

        </div>

    </div>

</div>
