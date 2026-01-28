<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "task_submissions".
 *
 * @property int $id
 * @property int $task_id
 * @property int $user_id
 * @property string|null $evidence_file
 * @property string|null $submission_text
 * @property string|null $status
 * @property int|null $awarded_points
 * @property int|null $submitted_at
 * @property int|null $reviewed_at
 * @property int|null $reviewed_by
 *
 * @property Tasks $task
 * @property User $user
 */
class TaskSubmission extends \yii\db\ActiveRecord
{

    /**
     * ENUM field values
     */
    const STATUS_PENDING = 'PENDING';
    const STATUS_APPROVED = 'APPROVED';
    const STATUS_REJECTED = 'REJECTED';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'task_submissions';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['evidence_file', 'submission_text', 'submitted_at', 'reviewed_at', 'reviewed_by'], 'default', 'value' => null],
            [['status'], 'default', 'value' => 'PENDING'],
            [['awarded_points'], 'default', 'value' => 0],
            [['task_id', 'user_id'], 'required'],
            [['task_id', 'user_id', 'awarded_points', 'submitted_at', 'reviewed_at', 'reviewed_by'], 'integer'],
            [['submission_text', 'status'], 'string'],
            [['evidence_file'], 'string', 'max' => 255],
            ['status', 'in', 'range' => array_keys(self::optsStatus())],
            [['task_id'], 'exist', 'skipOnError' => true, 'targetClass' => Tasks::class, 'targetAttribute' => ['task_id' => 'id']],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['user_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'task_id' => 'Task ID',
            'user_id' => 'User ID',
            'evidence_file' => 'Evidence File',
            'submission_text' => 'Submission Text',
            'status' => 'Status',
            'awarded_points' => 'Awarded Points',
            'submitted_at' => 'Submitted At',
            'reviewed_at' => 'Reviewed At',
            'reviewed_by' => 'Reviewed By',
        ];
    }

    /**
     * Gets query for [[Task]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTask()
    {
        return $this->hasOne(Tasks::class, ['id' => 'task_id']);
    }

    /**
     * Gets query for [[User]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }


    /**
     * column status ENUM value labels
     * @return string[]
     */
    public static function optsStatus()
    {
        return [
            self::STATUS_PENDING => 'PENDING',
            self::STATUS_APPROVED => 'APPROVED',
            self::STATUS_REJECTED => 'REJECTED',
        ];
    }

    /**
     * @return string
     */
    public function displayStatus()
    {
        return self::optsStatus()[$this->status];
    }

    /**
     * @return bool
     */
    public function isStatusPending()
    {
        return $this->status === self::STATUS_PENDING;
    }

    public function setStatusToPending()
    {
        $this->status = self::STATUS_PENDING;
    }

    /**
     * @return bool
     */
    public function isStatusApproved()
    {
        return $this->status === self::STATUS_APPROVED;
    }

    public function setStatusToApproved()
    {
        $this->status = self::STATUS_APPROVED;
    }

    /**
     * @return bool
     */
    public function isStatusRejected()
    {
        return $this->status === self::STATUS_REJECTED;
    }

    public function setStatusToRejected()
    {
        $this->status = self::STATUS_REJECTED;
    }
}
