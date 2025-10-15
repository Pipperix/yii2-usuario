<?php

namespace tests\_fixtures;

use yii\test\ActiveFixture;

class AssignmentFixture extends ActiveFixture
{
    public $modelClass = 'pcrt\User\Model\Assignment';
    public $tableName = 'auth_assignment';
}
