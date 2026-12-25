<?php

namespace app\models;

use Yii;
use yii\base\Model;

class LoginForm extends Model
{
    public $email;
    public $password;

    private $_user = false;

    public function rules()
    {
        return [

            ['email', 'required',
                'message' => 'Введите электронную почту.'
            ],

            ['email', 'email',
                'message' => 'Введите корректный адрес электронной почты.'
            ],

            ['password', 'required',
                'message' => 'Введите пароль.'
            ],

            ['password', 'string'],

            ['password', 'validatePassword'],

        ];
    }

    public function attributeLabels()
    {
        return [
            'email' => 'Электронная почта',
            'password' => 'Пароль',
        ];
    }

    public function validatePassword($attribute, $params)
    {
        if (!$this->hasErrors()) {

            $user = $this->getUser();

            if (!$user || !$user->validatePassword($this->password)) {

                $this->addError(
                    $attribute,
                    'Неверная электронная почта или пароль.'
                );
            }
        }
    }

    public function login()
    {
        if ($this->validate()) {

            return Yii::$app->user->login(
                $this->getUser()
            );
        }

        return false;
    }

    public function getUser()
    {
        if ($this->_user === false) {

            $this->_user = User::findByEmail($this->email);

        }

        return $this->_user;
    }
}