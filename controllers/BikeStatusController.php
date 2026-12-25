<?php

namespace app\controllers;

use app\models\BikeStatus;

class BikeStatusController extends DirectoryController
{
    public $modelClass = BikeStatus::class;

    public $title = 'Статусы велосипедов';

    public $field = 'status';

    public $fieldLabel = 'Название статуса';
}