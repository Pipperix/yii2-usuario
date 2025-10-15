<?php

/*
 * This file is part of the 2amigos/yii2-usuario project.
 *
 * (c) 2amigOS! <http://2amigos.us/>
 *
 * For the full copyright and license information, please view
 * the LICENSE file that was distributed with this source code.
 */

use pcrt\User\Widget\ConnectWidget;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/**
 * @var yii\web\View            $this
 * @var \pcrt\User\Form\LoginForm $model
 * @var \pcrt\User\Module         $module
 */

$this->title = Yii::t('usuario', 'Sign in');
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="site-login">
    <a href="/site/login" class="d-flex align-items-center justify-content-center mb-4">
        <img src="/img/logotipo.png" class="pcrt-logo" style="max-width:42px;" />
        <div class="site-title">
            <div class="type"><?= Yii::$app->params['name_first'] ?></div>
            <div class="name"><?= Yii::$app->params['name_last'] ?></div>
        </div>
    </a>
    <div class="container px-0" style="max-width: 32.5rem;width: 100%;">
        <?= $this->render('/shared/_alert', ['module' => Yii::$app->getModule('user')]) ?>
    </div>
    <div class="card" style="max-width: 32.5rem;width: 100%;">
        <div class="card-body">
            <div class="title"><?= Html::encode($this->title) ?></div>
            <?php $form = ActiveForm::begin(
                [
                    'id' => $model->formName(),
                    'enableAjaxValidation' => true,
                    'enableClientValidation' => false,
                    'validateOnBlur' => false,
                    'validateOnType' => false,
                    'validateOnChange' => false,
                ]
            ) ?>

            <?= $form->field(
                $model,
                'login',
                ['inputOptions' => ['autofocus' => 'autofocus', 'class' => 'form-control', 'tabindex' => '1']]
            ) ?>

            <?= $form
                ->field(
                    $model,
                    'password',
                    ['inputOptions' => ['class' => 'form-control', 'tabindex' => '2']]
                )
                ->passwordInput()
                ->label(
                    Yii::t('usuario', 'Password')
                        . ($module->allowPasswordRecovery ?
                            ' (' . Html::a(
                                Yii::t('usuario', 'Forgot password?'),
                                ['/user/recovery/request'],
                                ['tabindex' => '4']
                            )
                            . ')' : '')
                ) ?>

            <?= Html::submitButton(
                Yii::t('usuario', 'Sign in'),
                ['class' => 'btn btn-primary btn-block', 'tabindex' => '3']
            ) ?>

            <?php ActiveForm::end(); ?>
        </div>
        <?php if ($module->enableEmailConfirmation): ?>
            <p class="text-center">
                <?= Html::a(
                    Yii::t('usuario', 'Didn\'t receive confirmation message?'),
                    ['/user/registration/resend']
                ) ?>
            </p>
        <?php endif ?>
        <?php if ($module->enableRegistration): ?>
            <p class="text-center">
                <?= Html::a(Yii::t('usuario', 'Don\'t have an account? Sign up!'), ['/user/registration/register']) ?>
            </p>
        <?php endif ?>
        <?= ConnectWidget::widget(
            [
                'baseAuthUrl' => ['/user/security/auth'],
            ]
        ) ?>
    </div>
</div>