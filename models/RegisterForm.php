<?php

namespace app\models;

use Yii;
use yii\base\Model;

/**
 * ContactForm is the model behind the contact form.
 */
class RegisterForm extends Model
{
    public $full_name;
    public $login;
    public $password;
    public $phone;
    public $email;

    /**
     * @return array the validation rules.
     */
    public function rules()
    {
        return [
            // name, email, subject and body are required
            [['full_name', 'login', 'password', 'phone', 'email'], 'required'],
            [['full_name', 'login', 'password', 'phone', 'email'], 'string', 'max' => 255],

            ['full_name', 'match', 'pattern' => '/^[а-я\s]+$/iu', 'message' => 'ФИО (символы кириллицы и пробелы)'],

            ['login', 'string', 'min' => 7],
            ['login', 'unique', 'targetClass' => User::class],
            ['login', 'match', 'pattern' => '/^[a-z\d]+$/i', 'message' => 'логин (латиница и цифры, не менее 7 символов)'],

            ['password', 'string', 'min' => 8],

            ['phone', 'match', 'pattern'=> '/^\8\([\d]{3}\)[\d]{3}\-[\d]{2}\-[\d]{2}$/', 'message' => 'Формат телефона: 8(XXX)XXX-XX-XX'],

            // email has to be a valid email address
            ['email', 'email'],
        ];
    }

    /**
     * @return array customized attribute labels
     */
    public function attributeLabels()
    {
        return [
            'full_name' => 'ФИО',
            'login' => 'Логин',
            'password' => 'Пароль',
            'phone' => 'Номер телефона',
            'email' => 'Адресс элекронной почты',
        ];
    }

    /**
     * Sends an email to the specified email address using the information collected by this model.
     * @param string $email the target email address
     * @return bool whether the model passes validation
     */
    public function register(): User | false
    {
        if ($this->validate()) {
            $user = new User();
            $user->load($this->attributes, '');
            $user->password = Yii::$app->security->generatePasswordHash($this->password);
            $user->auth_key = Yii::$app->security->generateRandomString();
            $user->save();
        }
        return $user ?? false;
    }
}
