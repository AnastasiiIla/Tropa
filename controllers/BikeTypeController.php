<?php

namespace app\controllers;

use app\models\BikeType;

class BikeTypeController extends DirectoryController
{
    public $modelClass = BikeType::class;

    public $title = 'Типы велосипедов';

    public $field = 'type';

    public $fieldLabel = 'Название типа';

    public $hasDescription = true;
}