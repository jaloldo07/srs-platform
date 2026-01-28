<?php

use common\models\TaskSubmission;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Task Submissions';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="task-submission-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Task Submission', ['create'], ['class' => 'btn btn-success']) ?>
    </p>


    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            'task_id',
            'user_id',
            'evidence_file',
            'submission_text:ntext',
            //'status',
            //'awarded_points',
            //'submitted_at',
            //'reviewed_at',
            //'reviewed_by',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, TaskSubmission $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                 }
            ],
        ],
    ]); ?>


</div>
