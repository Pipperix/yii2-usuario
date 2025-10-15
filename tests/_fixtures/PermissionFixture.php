<?php

namespace tests\_fixtures;

use yii\test\ActiveFixture;

class PermissionFixture extends ActiveFixture
{
    public $modelClass = 'pcrt\User\Model\Permission';
    public $tableName = 'auth_item';
}
