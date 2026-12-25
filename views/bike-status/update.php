<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\BikeStatus $model */

$this->title = 'Update Bike Status: ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Bike Statuses', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="bike-status-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
