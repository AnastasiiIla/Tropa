<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\BikeStatus $model */

$this->title = 'Create Bike Status';
$this->params['breadcrumbs'][] = ['label' => 'Bike Statuses', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="bike-status-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
