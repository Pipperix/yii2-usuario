<?php

/*
 * This file is part of the 2amigos/yii2-usuario project.
 *
 * (c) 2amigOS! <http://2amigos.us/>
 *
 * For the full copyright and license information, please view
 * the LICENSE file that was distributed with this source code.
 */

use pcrt\User\Widget\SessionStatusWidget;
use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\Pjax;
use pcrt\User\Model\SessionHistory;
use pcrt\User\Search\SessionHistorySearch;
use yii\web\View;
use yii\data\ActiveDataProvider;

/**
 * @var View $this
 * @var SessionHistorySearch $searchModel
 * @var ActiveDataProvider $dataProvider
 * @var \pcrt\User\Model\User $user
 * @var \pcrt\User\Module $module
 */
?>

<?php $this->beginContent($module->viewPath . '/admin/update.php', ['user' => $user]) ?>
<div class="d-flex justify-content-end">
    <?= Html::a(
        Yii::t('usuario', 'Terminate all sessions'),
        ['/user/admin/terminate-sessions', 'id' => $user->id],
        [
            'class' => 'btn btn-danger btn-xs',
            'data-method' => 'post'
        ]
    ) ?>
</div>
<hr />

<?php Pjax::begin(); ?>

<?= GridView::widget([
    'dataProvider' => $dataProvider,
    'filterModel' => $searchModel,
    'columns' => [
        'user_agent',
        'ip',
        [
            'contentOptions' => [
                'class' => 'text-nowrap',
            ],
            'label' => Yii::t('usuario', 'Status'),
            'value' => function (SessionHistory $model) {
                return SessionStatusWidget::widget(['model' => $model]);
            },
        ],
        [
            'attribute' => 'updated_at',
            'format' => 'datetime'
        ],
    ],
]); ?>
<?php Pjax::end(); ?>

<?php $this->endContent() ?>