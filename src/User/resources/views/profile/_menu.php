<?php

/*
 * This file is part of the 2amigos/yii2-usuario project.
 *
 * (c) 2amigOS! <http://2amigos.us/>
 *
 * For the full copyright and license information, please view
 * the LICENSE file that was distributed with this source code.
 */

use yii\helpers\Html;
use pcrt\User\Module as UserModule;
use pcrt\User\Model\User;
use yii\bootstrap4\Nav;

/** @var User $user */
$user = Yii::$app->user->identity;
/** @var UserModule $module */
$module = Yii::$app->getModule('user');
$networksVisible = count(Yii::$app->authClientCollection->clients) > 0;

?>

<div class="card">
    <div class="card-header">
        <h3 class="card-title m-0">
            <div class="d-flex flex-wrap align-items-center justify-content-center">
                <?= Html::img(
                    $user->profile->getAvatarUrl(36),
                    [
                        'class' => 'rounded-lg mr-2 mb-1',
                        'alt' => $user->username,
                    ]
                ) ?>
                <?= $user->username ?>
            </div>
        </h3>
    </div>
    <div class="card-body">
        <?= Nav::widget([
            'options' => ['class' => 'nav nav-pills flex-column'], // nav verticale
            'items' => [
                [
                    'label' => Yii::t('usuario', 'Profile'),
                    'url' => ['/user/profile/profile'],
                    'linkOptions' => ['class' => 'nav-link'],
                    'active' => Yii::$app->controller->action->id === 'profile',
                ],
                [
                    'label' => Yii::t('usuario', 'Account'),
                    'url' => ['/user/profile/account'],
                    'linkOptions' => ['class' => 'nav-link'],
                    'active' => Yii::$app->controller->action->id === 'account',
                ],
                [
                    'label' => Yii::t('usuario', 'Session history'),
                    'url' => ['/user/profile/session-history'],
                    'visible' => $module->enableSessionHistory,
                    'linkOptions' => ['class' => 'nav-link'],
                    'active' => Yii::$app->controller->action->id === 'session-history',
                ],
                [
                    'label' => Yii::t('usuario', 'Privacy'),
                    'url' => ['/user/profile/privacy'],
                    'visible' => $module->enableGdprCompliance,
                    'linkOptions' => ['class' => 'nav-link'],
                    'active' => Yii::$app->controller->action->id === 'privacy',
                ],
                [
                    'label' => Yii::t('usuario', 'Networks'),
                    'url' => ['/user/profile/networks'],
                    'visible' => $networksVisible,
                    'linkOptions' => ['class' => 'nav-link'],
                    'active' => Yii::$app->controller->action->id === 'networks',
                ],
            ],
        ]) ?>
    </div>
</div>