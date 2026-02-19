<?php

namespace app\models;

use app\helpers\QrHelper;
use DateTime;
use Exception;
use Yii;

/**
 * This is the model class for table "links".
 *
 * @property int $id
 * @property string $original_link
 * @property string $hash
 * @property string $qr_data
 * @property int|null $counter
 * @property string $created_at
 * @property string $updated_at
 */
class Links extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%links}}';
    }

    /** {@inheritDoc} */
    public function behaviors()
    {
        return array_merge(parent::behaviors(), [
            [
                'class' => 'yii\behaviors\TimestampBehavior',
                'createdAtAttribute' => 'created_at',
                'updatedAtAttribute' => 'updated_at',
                'value' => function () {
                    return date('Y-m-d H:i:s');
                },
            ],
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['counter'], 'default', 'value' => 0],
            [['original_link', 'hash', 'qr_data'], 'required'],
            [['qr_data'], 'string'],
            [['counter'], 'integer'],
            [['original_link', 'hash'], 'string', 'max' => 255],
            [['original_link', 'hash'], 'unique', 'targetAttribute' => ['original_link', 'hash']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'original_link' => 'Original Link',
            'hash' => 'Hash',
            'qr_data' => 'Qr Data',
            'counter' => 'Counter',
        ];
    }

    final public static function make(string $uri): self
    {
        $exists = self::find()->where(["original_link" => $uri])->one();

        if ($exists) {
            return $exists;
        }

        $hash = sha1($uri);
        $link = Yii::$app->params["appUri"] . "/link/{$hash}";

        $qrCode = QrHelper::getComponent();
        $qrUri = $qrCode->setText($link)->setSize(250)->setMargin(5)->writeDataUri();

        $self = new self();
        $self->original_link = $uri;
        $self->hash = $hash;
        $self->qr_data = $qrUri;

        if ($self->save()) {
            $self->refresh();

            return $self;
        }

        $errors = array_values($self->firstErrors);
        throw new Exception($errors[0]);
    }

    public function addCount(): bool
    {
        $this->counter++;

        return (bool)$this->save();
    }
}
