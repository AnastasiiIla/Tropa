<?php

use yii\helpers\Html;

$this->title = 'Редактирование заявки №' . $model->id;

?>

<div class="rental-update">

    <div class="row justify-content-center">

        <div class="col-lg-7 col-md-10">

            <div class="bg-white rounded-4 shadow-sm p-4 p-md-5 mt-5 mb-5">

                <h1 class="text-center fs-2 mb-3">

                    <?= Html::encode($this->title) ?>

                </h1>

                <p class="text-center text-secondary mb-4">

                    Измените необходимые данные вашей заявки.

                </p>

                <?= $this->render('_form', [
                    'model' => $model,
                    'bikes' => $bikes,
                    'statuses' => $statuses,
                    'users' => $users,
                    'isAdmin' => $isAdmin,
                ]) ?>

            </div>

        </div>

    </div>

</div>
