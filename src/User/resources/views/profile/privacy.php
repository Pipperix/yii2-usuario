<?php

use yii\helpers\Html;

/** @var \yii\web\View $this */
/** @var \pcrt\User\Module $module */

$this->title = Yii::t('usuario', 'Privacy settings');

?>

<div class="row">
    <div class="col-12 col-md-4 col-lg-3">
        <?= $this->render('_menu') ?>
    </div>
    <div class="col-12 col-md-8 col-lg-9">
        <div class="card h-100">
            <div class="card-body">
                <div class="container-fluid mb-3">
                    <h3><?= Yii::t('usuario', 'Export my data') ?></h3>
                    <p><?= Yii::t(
                            'usuario',
                            'Here you can download your personal data in a comma separated values format.'
                        ) ?>
                    </p>
                    <?= Html::a(
                        Yii::t('usuario', 'Download my data'),
                        ['/user/profile/export'],
                        [
                            'class' => 'btn btn-info',
                            'target' => '_blank'
                        ]
                    )
                    ?>
                </div>
                <hr />
                <div class="container-fluid">
                    <h3><?= Yii::t('usuario', 'Delete my account') ?></h3>
                    <p><?= Yii::t(
                            'usuario',
                            'This will remove your personal data from this site. You will no longer be able to sign in.'
                        ) ?>
                    </p>
                    <?php if ($module->allowAccountDelete): ?>
                        <?= Html::a(
                            Yii::t('usuario', 'Delete account'),
                            ['delete'],
                            [
                                'id' => 'gdpr-del-button',
                                'class' => 'btn btn-danger',
                                'data-method' => 'post',
                                'data-confirm' => Yii::t('usuario', 'Are you sure? There is no going back'),
                            ]
                        ) ?>
                    <?php else:
                        echo Html::a(
                            Yii::t('usuario', 'Delete'),
                            ['/user/profile/gdpr-delete'],
                            [
                                'class' => 'btn btn-danger',
                                'id' => 'gdpr-del-button',

                            ]
                        )
                    ?>
                    <?php endif ?>
                </div>
            </div>
        </div>
    </div>
</div>