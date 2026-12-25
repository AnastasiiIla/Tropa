<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\RentalStatus $model */

$this->title = 'Create Rental Status';
$this->params['breadcrumbs'][] = ['label' => 'Rental Statuses', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="rental-status-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
