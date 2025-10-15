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
use yii\widgets\ActiveForm;

/**
 * @var yii\web\View                   $this
 * @var \pcrt\User\Form\RegistrationForm $model
 * @var \pcrt\User\Model\User            $user
 * @var \pcrt\User\Module                $module
 */

$this->title = Yii::t('usuario', 'Sign up');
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
    <div class="card" style="max-width: 32.5rem;width: 100%;">
        <div class="card-body">
            <div class="title"><?= Html::encode($this->title) ?></div>
            <?php $form = ActiveForm::begin(
                [
                    'id' => $model->formName(),
                    'enableAjaxValidation' => true,
                    'enableClientValidation' => false,
                ]
            ); ?>

            <?= $form->field($model, 'email')->textInput(['autofocus' => true]) ?>

            <?= $form->field($model, 'username') ?>

            <?php if ($module->generatePasswords === false): ?>
                <?= $form->field($model, 'password')->passwordInput() ?>
            <?php endif ?>

            <?php if ($module->enableGdprCompliance): ?>
                <?= $form->field($model, 'gdpr_consent')->checkbox(['value' => 1]) ?>
            <?php endif ?>

            <?= Html::submitButton(Yii::t('usuario', 'Sign up'), ['class' => 'btn btn-primary btn-block']) ?>

            <?php ActiveForm::end(); ?>
        </div>
        <p class="text-center">
            <?= Html::a(Yii::t('usuario', 'Already registered? Sign in!'), ['/user/security/login']) ?>
        </p>
    </div>
</div>