<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "tasks".
 *
 * @property int $id
 * @property int $category_id
 * @property string $title
 * @property string|null $description
 * @property int|null $points
 * @property string|null $start_date
 * @property string|null $end_date
 * @property string|null $location
 * @property string|null $verification_type
 * @property int|null $status
 * @property int|null $created_at
 * @property int|null $updated_at
 *
 * @property Categories $category
 * @property TaskRegistrations[] $taskRegistrations
 * @property TaskSubmissions[] $taskSubmissions
 */
class Task extends \yii\db\ActiveRecord
{

    /**
     * ENUM field values
     */
    const VERIFICATION_TYPE_UPLOAD = 'UPLOAD';
    const VERIFICATION_TYPE_QR = 'QR';
    const VERIFICATION_TYPE_MANUAL = 'MANUAL';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'tasks';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['description', 'start_date', 'end_date', 'location', 'created_at', 'updated_at'], 'default', 'value' => null],
            [['points'], 'default', 'value' => 10],
            [['verification_type'], 'default', 'value' => 'UPLOAD'],
            [['status'], 'default', 'value' => 1],
            [['category_id', 'title'], 'required'],
            [['category_id', 'points', 'status', 'created_at', 'updated_at'], 'integer'],
            [['description', 'verification_type'], 'string'],
            [['start_date', 'end_date'], 'safe'],
            [['title', 'location'], 'string', 'max' => 255],
            ['verification_type', 'in', 'range' => array_keys(self::optsVerificationType())],
            [['category_id'], 'exist', 'skipOnError' => true, 'targetClass' => Categories::class, 'targetAttribute' => ['category_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'category_id' => 'Category ID',
            'title' => 'Title',
            'description' => 'Description',
            'points' => 'Points',
            'start_date' => 'Start Date',
            'end_date' => 'End Date',
            'location' => 'Location',
            'verification_type' => 'Verification Type',
            'status' => 'Status',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[Category]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCategory()
    {
        return $this->hasOne(Categories::class, ['id' => 'category_id']);
    }

    /**
     * Gets query for [[TaskRegistrations]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTaskRegistrations()
    {
        return $this->hasMany(TaskRegistrations::class, ['task_id' => 'id']);
    }

    /**
     * Gets query for [[TaskSubmissions]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTaskSubmissions()
    {
        return $this->hasMany(TaskSubmissions::class, ['task_id' => 'id']);
    }


    /**
     * column verification_type ENUM value labels
     * @return string[]
     */
    public static function optsVerificationType()
    {
        return [
            self::VERIFICATION_TYPE_UPLOAD => 'UPLOAD',
            self::VERIFICATION_TYPE_QR => 'QR',
            self::VERIFICATION_TYPE_MANUAL => 'MANUAL',
        ];
    }

    /**
     * @return string
     */
    public function displayVerificationType()
    {
        return self::optsVerificationType()[$this->verification_type];
    }

    /**
     * @return bool
     */
    public function isVerificationTypeUpload()
    {
        return $this->verification_type === self::VERIFICATION_TYPE_UPLOAD;
    }

    public function setVerificationTypeToUpload()
    {
        $this->verification_type = self::VERIFICATION_TYPE_UPLOAD;
    }

    /**
     * @return bool
     */
    public function isVerificationTypeQr()
    {
        return $this->verification_type === self::VERIFICATION_TYPE_QR;
    }

    public function setVerificationTypeToQr()
    {
        $this->verification_type = self::VERIFICATION_TYPE_QR;
    }

    /**
     * @return bool
     */
    public function isVerificationTypeManual()
    {
        return $this->verification_type === self::VERIFICATION_TYPE_MANUAL;
    }

    public function setVerificationTypeToManual()
    {
        $this->verification_type = self::VERIFICATION_TYPE_MANUAL;
    }
}
