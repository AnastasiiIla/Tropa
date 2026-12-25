<?php

use yii\helpers\Html;

$this->title = 'Каталог велосипедов';

?>

<h1>
    <?= Html::encode($this->title) ?>
</h1>

<p>
    Выберите электровелосипед под свой маршрут.
    Запас хода зависит от рельефа и режима помощи.
</p>

<div class="row gy-4 mt-2">

    <?php foreach ($bikes as $bike): ?>

        <article class="col-md-4 d-flex flex-column">

            <div class="photo">

                <?php if (!empty($bike->image)): ?>

                    <?= Html::img(
                        '@web/' . ltrim($bike->image, '/'),
                        [
                            'alt' => $bike->name
                        ]
                    ) ?>

                <?php else: ?>

                    <?= Html::img(
                        '@web/images/ride.jpg',
                        [
                            'alt' => $bike->name
                        ]
                    ) ?>

                <?php endif; ?>

                <span>
                    <?= Html::encode($bike->status->status) ?>
                </span>

            </div>

            <h3>
                <?= Html::encode($bike->name) ?>
            </h3>

            <p class="text-secondary">

                <?= Html::encode($bike->type->type) ?>

            </p>

            <?php if ((int) $bike->id === 1): ?>

                <p>
                    Широкие покрышки для песка
                    и рыхлого грунта.
                </p>

                <p>
                    До 55 км · <strong>650 ₽/час</strong>
                </p>

            <?php elseif ((int) $bike->id === 2): ?>

                <p>
                    Удобная посадка для долгих
                    прогулок по парку.
                </p>

                <p>
                    До 70 км · <strong>450 ₽/час</strong>
                </p>

            <?php elseif ((int) $bike->id === 3): ?>

                <p>
                    Амортизация для неровных
                    лесных дорожек.
                </p>

                <p>
                    До 60 км · <strong>550 ₽/час</strong>
                </p>

            <?php else: ?>

                <p>
                    <?= Html::encode($bike->type->description) ?>
                </p>

            <?php endif; ?>

            <div class="mt-auto">

                <?php if ((int) $bike->status_id === 1): ?>

                    <?= Html::a(
                        'Арендовать →',
                        [
                            '/rental/create',
                            'bike_id' => $bike->id
                        ],
                        [
                            'class' => 'action'
                        ]
                    ) ?>

                <?php else: ?>

                    <button class="btn btn-secondary rounded-pill px-4 py-3"
                            disabled>

                        Временно недоступен

                    </button>

                <?php endif; ?>

            </div>

        </article>

    <?php endforeach; ?>

</div>

<?php if (empty($bikes)): ?>

    <div class="alert alert-warning mt-4">

        На данный момент в каталоге нет велосипедов.

    </div>

<?php endif; ?>
