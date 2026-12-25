<?php

namespace app\controllers;

use app\models\RentalStatus;

class RentalStatusController extends DirectoryController
{
    public $modelClass = RentalStatus::class;

    public $title = 'Статусы аренды';

    public $field = 'status';

    public $fieldLabel = 'Название статуса';
}
