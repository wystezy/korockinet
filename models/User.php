<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "User".
 *
 * @property int $id
 * @property string $full_name
 * @property string $username
 * @property string $email
 * @property string $password
 * @property string $phone
 * @property int $admin
 *
 * @property App[] $apps
 */
class User extends \yii\db\ActiveRecord implements \yii\web\IdentityInterface
{

    public $password_repetition;
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'User';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
return [

        // обязательные
        [['full_name', 'username', 'email', 'password', 'password_repetition', 'phone', 'birth_date'], 'required'],

        // ФИО — кириллица и пробелы
        ['full_name', 'match', 'pattern' => '/^[а-яё\s]+$/iu', 'message' => 'Только кириллица и пробелы'],

        // логин — латиница + цифры, минимум 6
        ['username', 'match', 'pattern' => '/^[a-z0-9]{6,}$/i', 'message' => 'Логин: минимум 6 символов, латиница и цифры'],
        ['username', 'unique', 'message' => 'Этот логин уже занят'],

        // пароль — минимум 8, латиница и цифры
        ['password', 'match', 'pattern' => '/^[a-z0-9]{8,}$/i', 'message' => 'Пароль: минимум 8 символов, латиница и цифры'],

        // повтор пароля
        ['password_repetition', 'compare', 'compareAttribute' => 'password', 'message' => 'Пароли должны совпадать'],

        // email
        ['email', 'email'],

        // телефон 8(XXX) XXX-XX-XX
        ['phone', 'match', 'pattern' => '/^8\d{10}$/', 'message' => 'Номер должен содержать 11 цифр и начинаться с 8'],


        // дата рождения — старше 18
        ['birth_date', 'validateAge'],

        // админ по умолчанию 0
        ['admin', 'default', 'value' => 0],
        ['admin', 'integer'],
    ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'full_name' => 'Имя',
            'username' => 'Логин',
            'email' => 'Почта',
            'password' => 'Пароль',
            'password_repetition' => 'Повтор пароля',
            'phone' => 'Телефон',
            'birth_date' => 'Дата рождения',
            'admin' => 'Admin',
        ];
    }

    /**
     * Gets query for [[Apps]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getApps()
    {
        return $this->hasMany(App::class, ['user_id' => 'id']);
    }

public function validateAge($attribute)
{
    if (!$this->$attribute) {
        return;
    }

    $birthDate = new \DateTime($this->$attribute);
    $today = new \DateTime();
    $age = $today->diff($birthDate)->y;

    if ($age < 18) {
        $this->addError($attribute, 'Вам должно быть больше 18 лет');
    }
}

    /**
     * {@inheritdoc}
     */
    public static function findIdentity($id)
    {
        return static::findOne($id);
    }

    /**
     * {@inheritdoc}
     */
    public static function findIdentityByAccessToken($token, $type = null)
    {

    }

    /**
     * Finds user by username
     *
     * @param string $username
     * @return static|null
     */
    public static function findByUsername($username)
    {
         return User::findOne(['username'=>$username]);
    }

    /**
     * {@inheritdoc}
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * {@inheritdoc}
     */
    public function getAuthKey()
    {

    }

    /**
     * {@inheritdoc}
     */
    public function validateAuthKey($authKey)
    {

    }

    /**
     * Validates password
     *
     * @param string $password password to validate
     * @return bool if password provided is valid for current user
     */
    public function validatePassword($password)
    {
        return $this->password === $password;
    }



    public function isAdmin()
    {
        return boolval($this->admin);
    } 

}
