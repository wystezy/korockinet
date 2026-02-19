<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "app".
 *
 * @property int $id
 * @property int $user_id
 * @property int $course_id
 * @property string $start
 * @property string $count
 * @property int $payment_optin
 * @property string $feedback
 *
 * @property Course $course
 * @property User $user
 */
class App extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'app';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['user_id', 'course_id', 'start', 'count', 'payment_optin', 'feedback'], 'required'],
            [['user_id', 'course_id', 'payment_optin'], 'integer'],
            [['start'], 'safe'],
            [['count', 'feedback'], 'string'],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['user_id' => 'id']],
            [['course_id'], 'exist', 'skipOnError' => true, 'targetClass' => Course::class, 'targetAttribute' => ['course_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'user_id' => 'ID Пользователя',
            'course_id' => 'ID Бани',
            'start' => 'Начало',
            'count' => 'Количество человек',
            'payment_optin' => 'Статус оплаты',
            'feedback' => 'Обратная связь',
        ];
    }

    /**
     * Gets query for [[Course]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCourse()
    {
        return $this->hasOne(Course::class, ['id' => 'course_id']);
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

}
