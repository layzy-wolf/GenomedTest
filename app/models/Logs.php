<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "logs".
 *
 * @property int $id
 * @property int|null $level
 * @property string|null $category
 * @property float|null $log_time
 * @property string|null $prefix
 * @property string|null $message
 * @property string|null $external_ip
 */
class Logs extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%logs}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['level', 'category', 'log_time', 'prefix', 'message', 'external_ip'], 'default', 'value' => null],
            [['level'], 'integer'],
            [['log_time'], 'number'],
            [['prefix', 'message'], 'string'],
            [['category', 'external_ip'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'level' => 'Level',
            'category' => 'Category',
            'log_time' => 'Log Time',
            'prefix' => 'Prefix',
            'message' => 'Message',
            'external_ip' => 'External Ip',
        ];
    }

    /** 
     * @property int|null $level
     * @property string|null $category
     * @property float|null $log_time
     * @property string|null $prefix
     * @property string|null $message
     * @property string|null $external_ip
     * 
     * @return bool
     */
    final public static function logMessage(
        $level = null,
        $category = null,
        $log_time = null,
        $prefix = null,
        $message = null,
        $external_ip = null
    ): bool
    {
        $self = new self();
        $self->level = $level;
        $self->category = $category;
        $self->log_time = $log_time;
        $self->prefix = $prefix;
        $self->message = $message;
        $self->external_ip = $external_ip;

        return (bool)$self->save();
    }
}
