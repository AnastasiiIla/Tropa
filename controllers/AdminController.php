<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use app\models\User;
use app\models\Bike;
use app\models\Rental;

class AdminController extends Controller
{
    public function beforeAction($action)
    {
        if (!parent::beforeAction($action)) {
            return false;
        }

        $user = Yii::$app->user->identity;

        if (!$user || !$user->isAdmin()) {

            Yii::$app->session->setFlash(
                'error',
                'У вас нет доступа к административной панели.'
            );

            $this->redirect(['/site/index'])->send();

            return false;
        }

        return true;
    }

    public function actionIndex()
    {
        $usersCount = User::find()->count();

        $bikesCount = Bike::find()->count();

        $rentalsCount = Rental::find()->count();

        $newRentalsCount = Rental::find()
            ->where(['status_id' => 1])
            ->count();

        return $this->render('index', [

            'usersCount' => $usersCount,

            'bikesCount' => $bikesCount,

            'rentalsCount' => $rentalsCount,

            'newRentalsCount' => $newRentalsCount,

        ]);
    }
}