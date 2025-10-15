<?php

/*
 * This file is part of the 2amigos/yii2-usuario project.
 *
 * (c) 2amigOS! <http://2amigos.us/>
 *
 * For the full copyright and license information, please view
 * the LICENSE file that was distributed with this source code.
 */

/**
 * @var yii\web\View $this
 * @var \pcrt\User\Model\Role $model
 */

use pcrt\User\Helper\AuthHelper;
use pcrt\widgets\select2\Select2;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

$unassignedItems = Yii::$container->get(AuthHelper::class)->getUnassignedItems($model);
?>

<?php $form = ActiveForm::begin(
    [
        'enableClientValidation' => false,
        'enableAjaxValidation' => true,
        'options' => ['class' => 'p-3'],
    ]
) ?>

<?= $form->field($model, 'name') ?>

<?= $form->field($model, 'description') ?>

<?= $form->field($model, 'rule')->widget(Select2::class, [
    'items' => ArrayHelper::map(Yii::$app->getAuthManager()->getRules(), 'name', 'name'),
    'options' => [
        'placeholder' => Yii::t('usuario', 'Select rule...'),
        'multiple' => false,
    ],
    'clientOptions' => [
        'allowClear' => true,
        'width' => '100%',
    ],
]) ?>

<?= $form->field($model, 'children')->widget(Select2::class, [
    'items' => $unassignedItems,
    'options' => [
        'placeholder' => Yii::t('usuario', 'Select children...'),
        'multiple' => true
    ],
    'clientOptions' => [
        'allowClear' => true,
        'width' => '100%',
    ],
]) ?>

<?= Html::submitButton(Yii::t('usuario', 'Save'), ['class' => 'btn btn-success btn-block']) ?>

<?php ActiveForm::end() ?>
