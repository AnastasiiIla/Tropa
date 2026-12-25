<?php

namespace app\controllers;

use Yii;
use app\models\Rental;
use app\models\RentalSearch;
use app\models\Bike;
use app\models\RentalStatus;
use app\models\User;
use yii\helpers\ArrayHelper;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\ForbiddenHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;

class RentalController extends Controller
{
    public function behaviors()
    {
        return [

            'access' => [

                'class' => AccessControl::class,

                'rules' => [

                    [
                        'allow' => true,
                        'roles' => ['@'],
                    ],

                ],
            ],

            'verbs' => [

                'class' => VerbFilter::class,

                'actions' => [
                    'delete' => ['POST'],
                ],

            ],

        ];
    }

    protected function isAdmin()
    {
        return Yii::$app->user->identity->isAdmin();
    }

    public function actionIndex()
    {
        $searchModel = new RentalSearch();

        $dataProvider = $searchModel->search(
            Yii::$app->request->queryParams
        );

        return $this->render('index', [

            'searchModel' => $searchModel,

            'dataProvider' => $dataProvider,

            'isAdmin' => $this->isAdmin(),

        ]);
    }

    public function actionView($id)
    {
        $model = $this->findModel($id);

        return $this->render('view', [

            'model' => $model,

            'isAdmin' => $this->isAdmin(),

        ]);
    }

    public function actionCreate($bike_id = null)
    {
        $model = new Rental();

        $model->user_id = Yii::$app->user->id;

        $model->status_id = 1;

        if ($bike_id !== null) {

            $bike = Bike::findOne([
                'id' => $bike_id
            ]);

            if ($bike === null) {

                throw new NotFoundHttpException(
                    'Велосипед не найден.'
                );
            }

            if ((int) $bike->status_id !== 1) {

                Yii::$app->session->setFlash(
                    'error',
                    'Этот велосипед временно недоступен.'
                );

                return $this->redirect(['/ride/catalog']);
            }

            $model->bike_id = $bike->id;
        }

        if ($model->load(Yii::$app->request->post())) {

            if (!$this->isAdmin()) {

                $model->user_id = Yii::$app->user->id;

                $model->status_id = 1;
            }

            if ($this->saveRental($model)) {

                Yii::$app->session->setFlash(
                    'success',
                    'Заявка на аренду успешно создана!'
                );

                return $this->redirect([
                    'view',
                    'id' => $model->id
                ]);
            }
        }

        return $this->render(
            'create',
            $this->getFormData($model)
        );
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if (!$this->isAdmin() && (int) $model->status_id !== 1) {

            throw new ForbiddenHttpException(
                'Редактировать можно только новые заявки.'
            );
        }

        if ($model->load(Yii::$app->request->post())) {

            if (!$this->isAdmin()) {

                $model->user_id = Yii::$app->user->id;

                $model->status_id = 1;
            }

            if ($this->saveRental($model)) {

                Yii::$app->session->setFlash(
                    'success',
                    'Заявка успешно изменена!'
                );

                return $this->redirect([
                    'view',
                    'id' => $model->id
                ]);
            }
        }

        return $this->render(
            'update',
            $this->getFormData($model)
        );
    }

    public function actionDelete($id)
    {
        $model = $this->findModel($id);

        if (!$this->isAdmin() && (int) $model->status_id !== 1) {

            throw new ForbiddenHttpException(
                'Удалять можно только новые заявки.'
            );
        }

        $model->delete();

        Yii::$app->session->setFlash(
            'success',
            'Заявка успешно удалена.'
        );

        return $this->redirect(['index']);
    }

    protected function saveRental($model)
    {
        if (!$model->validate()) {

            return false;
        }

        $bike = Bike::findOne($model->bike_id);

        if ($bike === null) {

            $model->addError(
                'bike_id',
                'Велосипед не найден.'
            );

            return false;
        }

        if (
            (int) $bike->status_id !== 1 &&
            (
                $model->isNewRecord ||
                (int) $model->getOldAttribute('bike_id') !== (int) $bike->id
            )
        ) {

            $model->addError(
                'bike_id',
                'Этот велосипед временно недоступен.'
            );

            return false;
        }

        return $model->save(false);
    }

    protected function getFormData($model)
    {
        $bikeQuery = Bike::find()->where([
            'status_id' => 1
        ]);

        if (!$model->isNewRecord) {

            $bikeQuery->orWhere([
                'id' => $model->getOldAttribute('bike_id')
            ]);
        }

        $bikes = ArrayHelper::map(
            $bikeQuery->all(),
            'id',
            'name'
        );

        if ($this->isAdmin()) {

            $users = ArrayHelper::map(
                User::find()->all(),
                'id',
                'email'
            );

            $statuses = ArrayHelper::map(
                RentalStatus::find()->all(),
                'id',
                'status'
            );

        } else {

            $users = ArrayHelper::map(
                User::find()->where([
                    'id' => Yii::$app->user->id
                ])->all(),
                'id',
                'email'
            );

            $statuses = ArrayHelper::map(
                RentalStatus::find()->where([
                    'id' => 1
                ])->all(),
                'id',
                'status'
            );
        }

        return [

            'model' => $model,

            'bikes' => $bikes,

            'users' => $users,

            'statuses' => $statuses,

            'isAdmin' => $this->isAdmin(),

        ];
    }

    protected function findModel($id)
    {
        $model = Rental::findOne([
            'id' => $id
        ]);

        if ($model === null) {

            throw new NotFoundHttpException(
                'Заявка не найдена.'
            );
        }

        if (
            !$this->isAdmin() &&
            (int) $model->user_id !== (int) Yii::$app->user->id
        ) {

            throw new ForbiddenHttpException(
                'У вас нет доступа к чужой заявке.'
            );
        }

        return $model;
    }
}