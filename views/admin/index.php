<?php

use yii\helpers\Html;

$this->title = 'Административная панель';

?>

<div class="admin-index">

    <div class="d-flex flex-wrap justify-content-between
                align-items-center mt-4 mb-4">

        <div>

            <h1 class="mb-3">

                <?= Html::encode($this->title) ?>

            </h1>

            <p class="text-secondary">

                Управление сервисом аренды
                электровелосипедов «Тропа».

            </p>

        </div>

        <div class="text-end">

            <span class="badge bg-success rounded-pill px-4 py-2">

                Администратор

            </span>

            <p class="mt-2 text-secondary">

                <?= Html::encode(Yii::$app->user->identity->email) ?>

            </p>

        </div>

    </div>

    <div class="row g-4 mb-5">

        <div class="col-lg-3 col-md-6">

            <div class="bg-white rounded-4 shadow-sm p-4 h-100">

                <p class="text-secondary mb-2">

                    Пользователи

                </p>

                <div class="display-5 fw-bold text-success">

                    <?= (int) $usersCount ?>

                </div>

            </div>

        </div>

        <div class="col-lg-3 col-md-6">

            <div class="bg-white rounded-4 shadow-sm p-4 h-100">

                <p class="text-secondary mb-2">

                    Электровелосипеды

                </p>

                <div class="display-5 fw-bold text-success">

                    <?= (int) $bikesCount ?>

                </div>

            </div>

        </div>

        <div class="col-lg-3 col-md-6">

            <div class="bg-white rounded-4 shadow-sm p-4 h-100">

                <p class="text-secondary mb-2">

                    Всего заявок

                </p>

                <div class="display-5 fw-bold text-success">

                    <?= (int) $rentalsCount ?>

                </div>

            </div>

        </div>

        <div class="col-lg-3 col-md-6">

            <div class="bg-warning rounded-4 shadow-sm p-4 h-100">

                <p class="text-dark mb-2">

                    Новые заявки

                </p>

                <div class="display-5 fw-bold text-dark">

                    <?= (int) $newRentalsCount ?>

                </div>

            </div>

        </div>

    </div>

    <h2 class="fs-2 mb-4">

        Основные разделы

    </h2>

    <div class="row g-4 mb-5">

        <div class="col-lg-4">

            <div class="bg-white rounded-4 shadow-sm p-4 h-100
                        d-flex flex-column">

                <h3 class="mt-0 mb-3">

                    Заявки на аренду

                </h3>

                <p class="text-secondary">

                    Просмотр поступивших заявок,
                    изменение статусов и управление
                    бронированиями велосипедов.

                </p>

                <div class="mt-auto">

                    <?= Html::a(
                        'Перейти к заявкам',
                        ['/rental/index'],
                        [
                            'class' => 'btn btn-success rounded-pill w-100 py-2'
                        ]
                    ) ?>

                </div>

            </div>

        </div>

        <div class="col-lg-4">

            <div class="bg-white rounded-4 shadow-sm p-4 h-100
                        d-flex flex-column">

                <h3 class="mt-0 mb-3">

                    Пользователи

                </h3>

                <p class="text-secondary">

                    Просмотр зарегистрированных пользователей,
                    редактирование контактных данных
                    и назначение ролей.

                </p>

                <div class="mt-auto">

                    <?= Html::a(
                        'Перейти к пользователям',
                        ['/user/index'],
                        [
                            'class' => 'btn btn-success rounded-pill w-100 py-2'
                        ]
                    ) ?>

                </div>

            </div>

        </div>

        <div class="col-lg-4">

            <div class="bg-white rounded-4 shadow-sm p-4 h-100
                        d-flex flex-column">

                <h3 class="mt-0 mb-3">

                    Электровелосипеды

                </h3>

                <p class="text-secondary">

                    Добавление новых велосипедов,
                    редактирование характеристик
                    и управление доступностью.

                </p>

                <div class="mt-auto">

                    <?= Html::a(
                        'Перейти к велосипедам',
                        ['/bike/index'],
                        [
                            'class' => 'btn btn-success rounded-pill w-100 py-2'
                        ]
                    ) ?>

                </div>

            </div>

        </div>

    </div>

    <h2 class="fs-2 mb-3">

        Справочники

    </h2>

    <p class="text-secondary mb-4">

        Управление дополнительными параметрами
        и настройками сервиса.

    </p>

    <div class="row g-4 mb-5">

        <div class="col-lg-6">

            <div class="bg-white rounded-4 shadow-sm p-4 h-100">

                <h3 class="mt-0 mb-3">

                    Типы велосипедов

                </h3>

                <p class="text-secondary">

                    Управление категориями электровелосипедов
                    и их описаниями.

                </p>

                <?= Html::a(
                    'Открыть справочник →',
                    ['/bike-type/index'],
                    [
                        'class' => 'btn btn-outline-success rounded-pill px-4'
                    ]
                ) ?>

            </div>

        </div>

        <div class="col-lg-6">

            <div class="bg-white rounded-4 shadow-sm p-4 h-100">

                <h3 class="mt-0 mb-3">

                    Статусы велосипедов

                </h3>

                <p class="text-secondary">

                    Настройка состояний велосипедов
                    и их доступности для аренды.

                </p>

                <?= Html::a(
                    'Открыть справочник →',
                    ['/bike-status/index'],
                    [
                        'class' => 'btn btn-outline-success rounded-pill px-4'
                    ]
                ) ?>

            </div>

        </div>

        <div class="col-lg-6">

            <div class="bg-white rounded-4 shadow-sm p-4 h-100">

                <h3 class="mt-0 mb-3">

                    Статусы аренды

                </h3>

                <p class="text-secondary">

                    Управление этапами обработки заявок
                    от создания до завершения аренды.

                </p>

                <?= Html::a(
                    'Открыть справочник →',
                    ['/rental-status/index'],
                    [
                        'class' => 'btn btn-outline-success rounded-pill px-4'
                    ]
                ) ?>

            </div>

        </div>

        <div class="col-lg-6">

            <div class="bg-white rounded-4 shadow-sm p-4 h-100">

                <h3 class="mt-0 mb-3">

                    Роли пользователей

                </h3>

                <p class="text-secondary">

                    Просмотр и управление справочником
                    ролей пользователей системы.

                </p>

                <?= Html::a(
                    'Открыть справочник →',
                    ['/role/index'],
                    [
                        'class' => 'btn btn-outline-success rounded-pill px-4'
                    ]
                ) ?>

            </div>

        </div>

    </div>

    <div class="text-center">

        <?= Html::a(
            'Вернуться на главную',
            ['/site/index'],
            [
                'class' => 'btn btn-warning rounded-pill px-5 py-3 fw-bold'
            ]
        ) ?>

    </div>

</div>