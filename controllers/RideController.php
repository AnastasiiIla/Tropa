<?php

namespace app\controllers;

use yii\web\Controller;
use app\models\Bike;

class RideController extends Controller
{
    public function actionCatalog()
    {
        $bikes = Bike::find()
            ->with(['type', 'status'])
            ->orderBy(['id' => SORT_ASC])
            ->all();

        return $this->render('catalog', [
            'bikes' => $bikes
        ]);
    }

    public function actionRoutes()
    {
        return $this->render('routes');
    }

    public function actionRental()
    {
        return $this->render('rental');
    }
}