<?php

/*
 * This file is part of the 2amigos/yii2-usuario project.
 *
 * (c) 2amigOS! <http://2amigos.us/>
 *
 * For the full copyright and license information, please view
 * the LICENSE file that was distributed with this source code.
 */

use yii\bootstrap4\ActiveForm;
use yii\bootstrap4\Nav;
use yii\helpers\Html;

/**
 * @var yii\web\View        $this
 * @var \pcrt\User\Model\User $user
 */

use yii\helpers\Url;

$this->title = Yii::t('usuario', 'Create a user account');
$this->params['breadcrumbs'][] = ['label' => Yii::t('usuario', 'Users'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
$currentRoute = Yii::$app->controller->getRoute();

?>
<div class="clearfix"></div>
<?= $this->render(
    '/shared/_alert',
    [
        'module' => Yii::$app->getModule('user'),
    ]
) ?>

<div class="container-fluid px-0">
    <div class="tab-wrapper">
        <?= $this->render('/shared/_menu') ?>
        <div class="row p-3">
            <div class="col-12 col-md-4 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <?= Nav::widget(
                            [
                                'options' => [
                                    'class' => 'nav nav-pills flex-column',
                                ],
                                'items' => [
                                    [
                                        'label' => Yii::t('usuario', 'Account details'),
                                        'url' => ['/user/admin/create'],
                                        'linkOptions' => ['class' => 'nav-link'],
                                        'options' => ['class' => 'nav-item'],
                                    ],
                                    [
                                        'label' => Yii::t('usuario', 'Profile details'),
                                        'url' => '#',
                                        'linkOptions' => ['class' => 'nav-link disabled', 'onclick' => 'return false;'],
                                        'options' => ['class' => 'nav-item'],
                                    ],
                                    [
                                        'label' => Yii::t('usuario', 'Information'),
                                        'url' => '#',
                                        'linkOptions' => ['class' => 'nav-link disabled', 'onclick' => 'return false;'],
                                        'options' => ['class' => 'nav-item'],
                                    ],
                                ],
                            ]
                        ) ?>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-8 col-lg-9">
                <div class="card">
                    <div class="card-body">
                        <div class="alert alert-info">
                            <?= Yii::t('usuario', 'Credentials will be sent to the user by email') ?>.
                            <?= Yii::t(
                                'usuario',
                                'A password will be generated automatically if not provided'
                            ) ?>.
                        </div>
                        <?php $form = ActiveForm::begin(
                            [
                                'enableAjaxValidation' => true,
                                'enableClientValidation' => false,
                            ]
                        ); ?>

                        <?= $this->render('/admin/_user', ['form' => $form, 'user' => $user]) ?>

                        <div class="form-group d-flex justify-content-center">
                            <div class="w-75">
                                <?= Html::submitButton(
                                    Yii::t('usuario', 'Save'),
                                    ['class' => 'btn btn-block btn-success']
                                ) ?>
                            </div>
                        </div>

                        <?php ActiveForm::end(); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>