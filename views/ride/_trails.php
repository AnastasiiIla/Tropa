<?php
use yii\helpers\Html;
$trails = [
    ['Сосновый круг','Лёгкий','6 км','40 мин','Старт у проката. Держитесь широкой грунтовой дорожки до развилки у сосен и вернитесь по внешнему кольцу.'],
    ['Вдоль озера','Средний','14 км','1 ч 30 мин','После лесной развилки сверните к озеру. На обратном пути вас ждёт затяжной подъём по гравию.'],
    ['Тихие поляны','Лёгкий','9 км','1 час','Езжайте по велодорожке до опушки и обратно. У дальней поляны есть место для пикника.'],
];
?>
<div class="row gy-4">
<?php foreach ($trails as $id=>[$name,$level,$distance,$time,$description]): ?>
<article class="col-md-4" id="trail<?= $id ?>">
<div class="photo"><?= Html::img("@web/images/trail$id.jpg",['alt'=>$name]) ?><span><?= $level ?></span></div>
<h3><?= Html::a($name.' →', $full ? ['/ride/catalog'] : ['/ride/routes','#'=>'trail'.$id]) ?></h3>
<p><?= $distance ?> &nbsp; · &nbsp; <?= $time ?></p>
<?php if ($full): ?><p><?= $description ?></p><?php endif ?>
</article>
<?php endforeach ?>
</div>
