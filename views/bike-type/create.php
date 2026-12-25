<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\BikeType $model */

$this->title = 'Create Bike Type';
$this->params['breadcrumbs'][] = ['label' => 'Bike Types', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="bike-type-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
