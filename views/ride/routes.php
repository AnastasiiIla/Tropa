<?php

use yii\helpers\Html;

$this->title = 'Маршруты и эко-тропы';
?>

<h1><?= $this->title ?></h1>

<p>Все прогулки начинаются и заканчиваются у проката. Время указано без остановок.</p>

<div class="row gy-4">

    <article class="col-md-4" id="trail0">
        <div class="photo">
            <?= Html::img('@web/images/trail0.jpg', ['alt' => 'Сосновый круг']) ?>
            <span>Лёгкий</span>
        </div>

        <h3>
            <?= Html::a('Сосновый круг →', ['/ride/catalog']) ?>
        </h3>

        <p>6 км &nbsp; · &nbsp; 40 мин</p>
        <p>Старт у проката. Держитесь широкой грунтовой дорожки до развилки у сосен и вернитесь по внешнему кольцу.</p>
    </article>

    <article class="col-md-4" id="trail1">
        <div class="photo">
            <?= Html::img('@web/images/trail1.jpg', ['alt' => 'Вдоль озера']) ?>
            <span>Средний</span>
        </div>

        <h3>
            <?= Html::a('Вдоль озера →', ['/ride/catalog']) ?>
        </h3>

        <p>14 км &nbsp; · &nbsp; 1 ч 30 мин</p>
        <p>После лесной развилки сверните к озеру. На обратном пути вас ждёт затяжной подъём по гравию.</p>
    </article>

    <article class="col-md-4" id="trail2">
        <div class="photo">
            <?= Html::img('@web/images/trail2.jpg', ['alt' => 'Тихие поляны']) ?>
            <span>Лёгкий</span>
        </div>

        <h3>
            <?= Html::a('Тихие поляны →', ['/ride/catalog']) ?>
        </h3>

        <p>9 км &nbsp; · &nbsp; 1 час</p>
        <p>Езжайте по велодорожке до опушки и обратно. У дальней поляны есть место для пикника.</p>
    </article>
</div>

<p>Маршруты учебные. На природе выбирайте дорожки, где разрешено движение на велосипеде.</p>

<?= Html::a('Выбрать велосипед →', ['/ride/catalog'], ['class' => 'action']) ?>
