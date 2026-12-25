<?php

use yii\helpers\Html;

$this->title = 'Аренда электровелосипедов в Петербурге';
?>

<section class="hero">
    <?= Html::img('@web/images/ride.jpg', [
        'alt' => 'Электровелосипед и велосипедист на лесной тропе'
    ]) ?>

    <div>
        <p class="tag">Прокат электровелосипедов</p>

        <h1>По тропам<br>с ветерком</h1>

        <p>
            Откройте зелёные уголки Петербурга.<br>
            Вы крутите педали, мотор помогает на подъёмах.
        </p>

        <?= Html::a(
            'Выбрать велосипед <span>→</span>',
            ['/ride/catalog'],
            ['class' => 'action pulse-button']
        ) ?>
    </div>
</section>

<section class="benefits row gy-4" aria-label="Что входит в прокат">

    <div class="col-md-4 d-flex align-items-center gap-3">
        <?= Html::img('@web/images/battery.svg', ['alt' => '']) ?>

        <div>
            <h3>Полный заряд</h3>
            <p>До 70 км на одной зарядке</p>
        </div>
    </div>

    <div class="col-md-4 d-flex align-items-center gap-3">
        <?= Html::img('@web/images/helmet.svg', ['alt' => '']) ?>

        <div>
            <h3>Шлем и замок</h3>
            <p>Уже включены в стоимость</p>
        </div>
    </div>

    <div class="col-md-4 d-flex align-items-center gap-3">
        <?= Html::img('@web/images/map.svg', ['alt' => '']) ?>

        <div>
            <h3>Подбор маршрута</h3>
            <p>По времени и сложности</p>
        </div>
    </div>
</section>

<section>
    <div class="heading">
        <h2>Популярные маршруты</h2>
        <?= Html::a('Все маршруты →', ['/ride/routes']) ?>
    </div>

    <div class="row gy-4">

        <article class="col-md-4" id="trail0">
            <div class="photo">
                <?= Html::img('@web/images/trail0.jpg', ['alt' => 'Сосновый круг']) ?>
                <span>Лёгкий</span>
            </div>

            <h3>
                <?= Html::a('Сосновый круг →', ['/ride/routes', '#' => 'trail0']) ?>
            </h3>

            <p>6 км &nbsp; · &nbsp; 40 мин</p>
        </article>

        <article class="col-md-4" id="trail1">
            <div class="photo">
                <?= Html::img('@web/images/trail1.jpg', ['alt' => 'Вдоль озера']) ?>
                <span>Средний</span>
            </div>

            <h3>
                <?= Html::a('Вдоль озера →', ['/ride/routes', '#' => 'trail1']) ?>
            </h3>

            <p>14 км &nbsp; · &nbsp; 1 ч 30 мин</p>
        </article>

        <article class="col-md-4" id="trail2">
            <div class="photo">
                <?= Html::img('@web/images/trail2.jpg', ['alt' => 'Тихие поляны']) ?>
                <span>Лёгкий</span>
            </div>

            <h3>
                <?= Html::a('Тихие поляны →', ['/ride/routes', '#' => 'trail2']) ?>
            </h3>

            <p>9 км &nbsp; · &nbsp; 1 час</p>
        </article>
    </div>
</section>