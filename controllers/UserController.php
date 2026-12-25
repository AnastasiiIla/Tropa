<?php

namespace app\controllers;

use Yii;
use app\models\User;
use app\models\UserSearch;
use app\models\Role;
use yii\helpers\ArrayHelper;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\ForbiddenHttpException;
use yii\filters\VerbFilter;
use yii\db\IntegrityException;

class UserController extends Controller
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

    public function actionIndex()
    {
        $this->checkAdmin();

        $searchModel = new UserSearch();

        $dataProvider = $searchModel->search(
            Yii::$app->request->queryParams
        );

        $dataProvider->query->with('role');

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionView($id)
    {
        $this->checkAdmin();

        $model = $this->findModel($id);

        return $this->render('view', [
            'model' => $model,
        ]);
    }

    public function actionCreate()
    {
        $model = new User();

        if ($model->load(Yii::$app->request->post())) {

            $model->role_id = 1;

            if ($model->save()) {

                Yii::$app->session->setFlash(
                    'success',
                    'Регистрация прошла успешно!'
                );

                return $this->redirect(['site/index']);
            }
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    public function actionUpdate($id)
    {
        $this->checkAdmin();

        $model = $this->findModel($id);

        $roles = ArrayHelper::map(
            Role::find()->all(),
            'id',
            'name'
        );

        if (Yii::$app->request->isPost) {

            $data = Yii::$app->request->post('User', []);

            $model->email = $data['email'] ?? $model->email;

            $model->phone = $data['phone'] ?? $model->phone;

            if ((int) $model->id !== (int) Yii::$app->user->id) {

                $model->role_id = $data['role_id'] ?? $model->role_id;

            }

            if ($model->save()) {

                Yii::$app->session->setFlash(
                    'success',
                    'Данные пользователя успешно изменены!'
                );

                return $this->redirect([
                    'view',
                    'id' => $model->id
                ]);
            }
        }

        return $this->render('update', [
            'model' => $model,
            'roles' => $roles,
        ]);
    }

    public function actionDelete($id)
    {
        $this->checkAdmin();

        $model = $this->findModel($id);

        if ((int) $model->id === (int) Yii::$app->user->id) {

            Yii::$app->session->setFlash(
                'error',
                'Вы не можете удалить собственный аккаунт.'
            );

            return $this->redirect(['index']);
        }

        try {

            $model->delete();

            Yii::$app->session->setFlash(
                'success',
                'Пользователь успешно удалён.'
            );

        } catch (IntegrityException $e) {

            Yii::$app->session->setFlash(
                'error',
                'Невозможно удалить пользователя, у которого есть заявки.'
            );
        }

        return $this->redirect(['index']);
    }

    protected function findModel($id)
    {
        $model = User::findOne([
            'id' => $id
        ]);

        if ($model !== null) {

            return $model;
        }

        throw new NotFoundHttpException(
            'Пользователь не найден.'
        );
    }

    protected function checkAdmin()
    {
        if (
            Yii::$app->user->isGuest ||
            (int) Yii::$app->user->identity->role_id !== 2
        ) {

            throw new ForbiddenHttpException(
                'У вас недостаточно прав доступа.'
            );
        }
    }
}