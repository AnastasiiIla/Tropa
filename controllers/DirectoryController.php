<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\db\IntegrityException;
use yii\data\ActiveDataProvider;

abstract class DirectoryController extends Controller
{
    public $modelClass;

    public $title;

    public $field;

    public $fieldLabel;

    public $hasDescription = false;

    public $protectedIds = [];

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

        $user = Yii::$app->user->identity;

        if (!$user || !$user->isAdmin()) {

            Yii::$app->session->setFlash(
                'error',
                'У вас нет доступа к справочникам.'
            );

            $this->redirect(['/site/index'])->send();

            return false;
        }

        Yii::$app->language = 'ru-RU';

        return true;
    }

    public function actionIndex()
    {
        $class = $this->modelClass;

        $dataProvider = new ActiveDataProvider([

            'query' => $class::find(),

            'pagination' => [
                'pageSize' => 10,
            ],

            'sort' => [
                'defaultOrder' => [
                    'id' => SORT_ASC
                ],
            ],

        ]);

        return $this->render('/directory/index', [

            'dataProvider' => $dataProvider,

            'title' => $this->title,

            'field' => $this->field,

            'fieldLabel' => $this->fieldLabel,

            'hasDescription' => $this->hasDescription,

            'protectedIds' => $this->protectedIds,

        ]);
    }

    public function actionView($id)
    {
        $model = $this->findModel($id);

        return $this->render('/directory/view', [

            'model' => $model,

            'title' => $this->title,

            'field' => $this->field,

            'fieldLabel' => $this->fieldLabel,

            'hasDescription' => $this->hasDescription,

            'protectedIds' => $this->protectedIds,

        ]);
    }

    public function actionCreate()
    {
        $class = $this->modelClass;

        $model = new $class();

        if ($model->load(Yii::$app->request->post())) {

            if ($this->saveRecord($model)) {

                Yii::$app->session->setFlash(
                    'success',
                    'Запись успешно добавлена!'
                );

                return $this->redirect(['index']);
            }
        }

        return $this->render('/directory/form', [

            'model' => $model,

            'title' => $this->title,

            'field' => $this->field,

            'fieldLabel' => $this->fieldLabel,

            'hasDescription' => $this->hasDescription,

        ]);
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if (in_array((int) $model->id, $this->protectedIds, true)) {

            Yii::$app->session->setFlash(
                'error',
                'Изменение системной записи запрещено.'
            );

            return $this->redirect(['index']);
        }

        if ($model->load(Yii::$app->request->post())) {

            if ($this->saveRecord($model)) {

                Yii::$app->session->setFlash(
                    'success',
                    'Изменения успешно сохранены!'
                );

                return $this->redirect(['index']);
            }
        }

        return $this->render('/directory/form', [

            'model' => $model,

            'title' => $this->title,

            'field' => $this->field,

            'fieldLabel' => $this->fieldLabel,

            'hasDescription' => $this->hasDescription,

        ]);
    }

    public function actionDelete($id)
    {
        $model = $this->findModel($id);

        if (in_array((int) $model->id, $this->protectedIds, true)) {

            Yii::$app->session->setFlash(
                'error',
                'Удаление системной записи запрещено.'
            );

            return $this->redirect(['index']);
        }

        try {

            $model->delete();

            Yii::$app->session->setFlash(
                'success',
                'Запись успешно удалена.'
            );

        } catch (IntegrityException $e) {

            Yii::$app->session->setFlash(
                'error',
                'Эта запись используется в других таблицах. Удаление невозможно.'
            );
        }

        return $this->redirect(['index']);
    }

    protected function saveRecord($model)
    {
        $field = $this->field;

        $class = $this->modelClass;

        if (!is_string($model->$field)) {

            $model->addError(
                $field,
                'Введите название.'
            );

            return false;
        }

        $model->$field = trim($model->$field);

        if (!$model->validate()) {
            return false;
        }

        $query = $class::find()->where([
            $field => $model->$field
        ]);

        if (!$model->isNewRecord) {

            $query->andWhere([
                '!=',
                'id',
                $model->id
            ]);
        }

        if ($query->exists()) {

            $model->addError(
                $field,
                'Запись с таким названием уже существует.'
            );

            return false;
        }

        return $model->save(false);
    }

    protected function findModel($id)
    {
        $class = $this->modelClass;

        $model = $class::findOne([
            'id' => $id
        ]);

        if ($model !== null) {

            return $model;
        }

        throw new NotFoundHttpException(
            'Запись не найдена.'
        );
    }
}