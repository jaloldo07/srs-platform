<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\TaskSubmission $model */

$this->title = 'Create Task Submission';
$this->params['breadcrumbs'][] = ['label' => 'Task Submissions', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="task-submission-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
