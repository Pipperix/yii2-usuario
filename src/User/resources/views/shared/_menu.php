<?php

/*
 * This file is part of the 2amigos/yii2-usuario project.
 *
 * (c) 2amigOS! <http://2amigos.us/>
 *
 * For the full copyright and license information, please view
 * the LICENSE file that was distributed with this source code.
 */

use yii\bootstrap4\Nav;
$currentRoute = Yii::$app->controller->getRoute();
?>

<nav>
    <div class="nav nav-tabs" id="nav-tab" role="tablist">
        <a class="nav-item nav-link <?= $currentRoute == 'user/admin/index' ? 'active' : '' ?>" href="<?= \yii\helpers\Url::to(['/user/admin/index']) ?>">
            <?= Yii::t('usuario', 'Users') ?>
        </a>
        <a class="nav-item nav-link <?= $currentRoute == 'user/role/index' ? 'active' : '' ?>" href="<?= \yii\helpers\Url::to(['/user/role/index']) ?>">
            <?= Yii::t('usuario', 'Roles') ?>
        </a>
        <a class="nav-item nav-link <?= $currentRoute == 'user/permission/index' ? 'active' : '' ?>" href="<?= \yii\helpers\Url::to(['/user/permission/index']) ?>">
            <?= Yii::t('usuario', 'Permissions') ?>
        </a>
        <a class="nav-item nav-link <?= $currentRoute == 'user/rule/index' ? 'active' : '' ?>" href="<?= \yii\helpers\Url::to(['/user/rule/index']) ?>">
            <?= Yii::t('usuario', 'Rules') ?>
        </a>
        <div class="nav-item dropdown">
            <a class="nav-link dropdown-toggle <?= (substr($currentRoute, strrpos($currentRoute, '/') + 1) === 'create') ? 'active' : '' ?>" id="create-tab" data-toggle="dropdown" href="#" role="button" aria-haspopup="true" aria-expanded="false">
                <?= Yii::t('usuario', 'Create') ?>
            </a>
            <div class="dropdown-menu" aria-labelledby="create-tab">
                <a class="dropdown-item" href="<?= \yii\helpers\Url::to(['/user/admin/create']) ?>">
                    <?= Yii::t('usuario', 'New user') ?>
                </a>
                <a class="dropdown-item" href="<?= \yii\helpers\Url::to(['/user/role/create']) ?>">
                    <?= Yii::t('usuario', 'New role') ?>
                </a>
                <a class="dropdown-item" href="<?= \yii\helpers\Url::to(['/user/permission/create']) ?>">
                    <?= Yii::t('usuario', 'New permission') ?>
                </a>
                <a class="dropdown-item" href="<?= \yii\helpers\Url::to(['/user/rule/create']) ?>">
                    <?= Yii::t('usuario', 'New rule') ?>
                </a>
            </div>
        </div>
    </div>
</nav>