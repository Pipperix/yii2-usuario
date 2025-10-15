<?php

/**
 * @var yii\web\View $this
 * @var \pcrt\User\Model\Rule $model
 */

use yii\helpers\Html;
use yii\widgets\ActiveForm;

?>


<?php $form = ActiveForm::begin(
    [
        'enableClientValidation' => false,
        'enableAjaxValidation' => true,
        'options' => ['class' => 'p-3'],
    ]
) ?>

<?= $form->field($model, 'name') ?>

<?= $form->field($model, 'className') ?>

<div class="form-group d-flex justify-content-center">
    <div class="w-75">
        <?= Html::submitButton(
            Yii::t('usuario', 'Save'),
            ['class' => 'btn btn-block btn-success']
        ) ?>
    </div>
</div>

<?php ActiveForm::end() ?>