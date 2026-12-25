<?php

use yii\helpers\Html;

$this->title = 'Просмотр записи';

?>

<div class="directory-view">

    <div class="row justify-content-center">

        <div class="col-lg-8">

            <div class="bg-white rounded-4 shadow-sm p-4 p-md-5 mt-5 mb-5">

                <h1 class="text-center fs-2 mb-3">

                    <?= Html::encode($this->title) ?>

                </h1>

                <p class="text-center text-secondary mb-4">

                    <?= Html::encode($title) ?>

                </p>

                <table class="table table-bordered align-middle">

                    <tbody>

                        <tr>

                            <th>Номер записи</th>

                            <td>

                                <?= (int) $model->id ?>

                            </td>

                        </tr>

                        <tr>

                            <th>

                                <?= Html::encode($fieldLabel) ?>

                            </th>

                            <td>

                                <?= Html::encode($model->$field) ?>

                            </td>

                        </tr>

                        <?php if ($hasDescription): ?>

                            <tr>

                                <th>Описание</th>

                                <td>

                                    <?= Html::encode(
                                        $model->description ?: 'Описание отсутствует'
                                    ) ?>

                                </td>

                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

                <?php if (!in_array((int) $model->id, $protectedIds, true)): ?>

                    <div class="d-flex flex-wrap justify-content-center gap-3 mt-4">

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
                                    'confirm' => 'Удалить эту запись?',
                                    'method' => 'post',
                                ],
                            ]
                        ) ?>

                    </div>

                <?php endif; ?>

                <div class="text-center mt-4">

                    <?= Html::a(
                        'Вернуться к справочнику',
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