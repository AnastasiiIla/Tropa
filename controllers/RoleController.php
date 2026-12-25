<?php

namespace app\controllers;

use app\models\Role;

class RoleController extends DirectoryController
{
    public $modelClass = Role::class;

    public $title = 'Роли пользователей';

    public $field = 'name';

    public $fieldLabel = 'Название роли';

    public $protectedIds = [1, 2];
}
