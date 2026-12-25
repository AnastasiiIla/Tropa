<?php

namespace app\controllers;

use Yii;
use app\models\Bike;
use app\models\BikeSearch;
use app\models\BikeType;
use app\models\BikeStatus;
use yii\helpers\ArrayHelper;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\ForbiddenHttpException;
use yii\filters\VerbFilter;
use yii\db\IntegrityException;

class BikeController extends Controller
{
    public function behaviors()
    {
        return [

            'verbs' => [

                'class' => VerbFilter::class,

                'actions' => [
                    'delete' => ['POST'],
                ],

            ],

        ];
    }

    public function beforeAction($action)
    {
        if (!parent::beforeAction($action)) {
            return false;
        }

        if (Yii::$app->user->isGuest) {

            Yii::$app->user->loginRequired();

            return false;
        }

        if ((int) Yii::$app->user->identity->role_id !== 2) {

            throw new ForbiddenHttpException(
                'У вас недостаточно прав доступа.'
            );
        }

        return true;
    }

    public function actionIndex()
    {
        $searchModel = new BikeSearch();

        $dataProvider = $searchModel->search(
            Yii::$app->request->queryParams
        );

        $dataProvider->query->with([
            'type',
            'status'
        ]);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionView($id)
    {
        $model = $this->findModel($id);

        return $this->render('view', [
            'model' => $model,
        ]);
    }

    public function actionCreate()
    {
        $model = new Bike();

        if ($model->load(Yii::$app->request->post())) {

            if ($model->save()) {

                Yii::$app->session->setFlash(
                    'success',
                    'Электровелосипед успешно добавлен!'
                );

                return $this->redirect([
                    'view',
                    'id' => $model->id
                ]);
            }
        }

        $types = ArrayHelper::map(
            BikeType::find()->all(),
            'id',
            'type'
        );

        $statuses = ArrayHelper::map(
            BikeStatus::find()->all(),
            'id',
            'status'
        );

        return $this->render('create', [
            'model' => $model,
            'types' => $types,
            'statuses' => $statuses,
        ]);
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post())) {

            if ($model->save()) {

                Yii::$app->session->setFlash(
                    'success',
                    'Информация о велосипеде обновлена!'
                );

                return $this->redirect([
                    'view',
                    'id' => $model->id
                ]);
            }
        }

        $types = ArrayHelper::map(
            BikeType::find()->all(),
            'id',
            'type'
        );

        $statuses = ArrayHelper::map(
            BikeStatus::find()->all(),
            'id',
            'status'
        );

        return $this->render('update', [
            'model' => $model,
            'types' => $types,
            'statuses' => $statuses,
        ]);
    }

    public function actionDelete($id)
    {
        $model = $this->findModel($id);

        try {

            $model->delete();

            Yii::$app->session->setFlash(
                'success',
                'Электровелосипед успешно удалён.'
            );

        } catch (IntegrityException $e) {

            Yii::$app->session->setFlash(
                'error',
                'Невозможно удалить велосипед, поскольку с ним связаны заявки.'
            );
        }

        return $this->redirect(['index']);
    }

    protected function findModel($id)
    {
        $model = Bike::findOne([
            'id' => $id
        ]);

        if ($model !== null) {
            return $model;
        }

        throw new NotFoundHttpException(
            'Электровелосипед не найден.'
        );
    }
}
