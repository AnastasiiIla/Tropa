<?php

use app\assets\AppAsset;
use yii\bootstrap5\NavBar;
use yii\bootstrap5\Nav;
use yii\helpers\Html;

AppAsset::register($this);

$logo = Html::img('@web/images/logo.svg', [
    'alt' => 'Логотип'
]) . 'Тропа';

$this->beginPage();

?>

<!DOCTYPE html>
<html lang="ru">

<head>

    <meta charset="<?= Yii::$app->charset ?>">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>

        <?= Html::encode($this->title) ?> · Тропа

    </title>

    <?= Html::csrfMetaTags() ?>

    <link rel="icon"
          href="<?= Yii::getAlias('@web') ?>/images/logo.svg">

    <?php $this->head() ?>

</head>

<body>

<?php $this->beginBody() ?>

<header>

    <?php

    NavBar::begin([

        'brandLabel' => $logo,

        'brandUrl' => ['/site/index'],

        'options' => [
            'class' => 'navbar navbar-expand-xl navbar-light'
        ],

        'screenReaderToggleText' => 'Меню',

    ]);

    echo Nav::widget([

        'options' => [
            'class' => 'navbar-nav ms-auto align-items-xl-center'
        ],

        'items' => [

            [
                'label' => 'Каталог велосипедов',
                'url' => ['/ride/catalog']
            ],

            [
                'label' => 'Маршруты и эко-тропы',
                'url' => ['/ride/routes']
            ],

            [
                'label' => 'Как арендовать',
                'url' => ['/ride/rental']
            ],

            [
                'label' => 'Контакты',
                'url' => ['/site/contact']
            ],

        ],

    ]);

    ?>

    <div class="d-flex flex-wrap align-items-center gap-2 ms-xl-3">

        <?php if (Yii::$app->user->isGuest): ?>

            <?= Html::a(
                'Войти',
                ['/site/login'],
                [
                    'class' => 'btn btn-outline-success rounded-pill px-4'
                ]
            ) ?>

            <?= Html::a(
                'Регистрация',
                ['/user/create'],
                [
                    'class' => 'btn btn-warning rounded-pill px-4 fw-bold'
                ]
            ) ?>

        <?php else: ?>

            <?php if (Yii::$app->user->identity->isAdmin()): ?>

                <?= Html::a(
                    'Админ-панель',
                    ['/admin/index'],
                    [
                        'class' => 'btn btn-warning rounded-pill px-3 fw-bold'
                    ]
                ) ?>

            <?php else: ?>

                <?= Html::a(
                    'Мои заявки',
                    ['/rental/index'],
                    [
                        'class' => 'btn btn-warning rounded-pill px-3 fw-bold'
                    ]
                ) ?>

            <?php endif; ?>

            <?= Html::beginForm(['/site/logout'], 'post') ?>

                <?= Html::submitButton(
                    'Выйти',
                    [
                        'class' => 'btn btn-outline-danger rounded-pill px-3'
                    ]
                ) ?>

            <?= Html::endForm() ?>

        <?php endif; ?>

    </div>

    <?php NavBar::end(); ?>

</header>

<main class="container">

    <?php foreach (Yii::$app->session->getAllFlashes(true) as $type => $messages): ?>

        <?php foreach ((array) $messages as $message): ?>

            <?php if ($type === 'error'): ?>

                <div class="alert alert-danger rounded-3 mt-3"
                     role="alert">

                    <?= Html::encode($message) ?>

                </div>

            <?php else: ?>

                <div class="alert alert-success rounded-3 mt-3"
                     role="alert">

                    <?= Html::encode($message) ?>

                </div>

            <?php endif; ?>

        <?php endforeach; ?>

    <?php endforeach; ?>

    <?= $content ?>

</main>

<footer>

    <div class="container d-flex flex-wrap gap-4 align-items-center">

        <?= Html::a(
            $logo,
            ['/site/index'],
            [
                'class' => 'navbar-brand'
            ]
        ) ?>

        <?= Html::a(
            'О прокате',
            ['/site/about']
        ) ?>

        <?= Html::a(
            'Контакты',
            ['/site/contact']
        ) ?>

        <span class="ms-lg-auto">

            Санкт-Петербург · Ежедневно с 9 до 21

        </span>

        <small>

            © <?= date('Y') ?> Тропа · Учебный проект

        </small>

    </div>

</footer>

<?php $this->endBody() ?>

</body>

</html>

<?php $this->endPage() ?>