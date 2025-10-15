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
 * @var yii\web\View               $this
 * @var yii\widgets\ActiveForm     $form
 * @var \pcrt\User\Form\RecoveryForm $model
 */

$this->title = Yii::t('usuario', 'Recover your password');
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

                <?= Html::submitButton(Yii::t('usuario', 'Continue'), ['class' => 'btn btn-primary btn-block']) ?><br>

                <?php ActiveForm::end(); ?>
            </div>
        </div>
    </div>
</div>
