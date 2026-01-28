<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var common\models\TaskSubmission $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="task-submission-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'task_id')->textInput() ?>

    <?= $form->field($model, 'user_id')->textInput() ?>

    <?= $form->field($model, 'evidence_file')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'submission_text')->textarea(['rows' => 6]) ?>

    <?= $form->field($model, 'status')->dropDownList([ 'PENDING' => 'PENDING', 'APPROVED' => 'APPROVED', 'REJECTED' => 'REJECTED', ], ['prompt' => '']) ?>

    <?= $form->field($model, 'awarded_points')->textInput() ?>

    <?= $form->field($model, 'submitted_at')->textInput() ?>

    <?= $form->field($model, 'reviewed_at')->textInput() ?>

    <?= $form->field($model, 'reviewed_by')->textInput() ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
