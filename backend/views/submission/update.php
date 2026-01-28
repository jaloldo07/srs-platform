<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\TaskSubmission $model */

$this->title = 'Update Task Submission: ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Task Submissions', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="task-submission-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
