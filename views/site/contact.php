<?php

use yii\helpers\Html;

$this->title = 'Контакты';
?>
<h1>Контакты</h1>
<div class="row gy-4">
    <div class="col-lg-6">
        <h3>Пункт проката «Тропа»</h3>
        <p>Санкт-Петербург, аллея Лесных Троп, 7<br>Павильон у главного входа в парк</p>
        <h3>Время работы</h3>
        <p>Каждый день с 9:00 до 21:00<br>Последняя выдача в 20:00</p>
        <h3>Почта</h3>
        <p>hello@tropa.example</p>
        <small>Адрес и почта вымышлены для учебного проекта.</small>
    </div>
    <div class="col-lg-6 photo">
        <?= Html::img('@web/images/ride.jpg', ['alt' => 'Велосипед у лесной дорожки']) ?>
    </div>
</div>
