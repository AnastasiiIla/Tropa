<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use yii\web\IdentityInterface;

class User extends ActiveRecord implements IdentityInterface
{
    public static function tableName()
    {
        return 'user';
    }

    public function rules()
    {
        return [

            ['email', 'required',
                'message' => 'Введите электронную почту.'
            ],

            ['email', 'email',
                'message' => 'Введите корректный адрес электронной почты.'
            ],

            ['email', 'unique',
                'message' => 'Пользователь с такой почтой уже существует.'
            ],

            ['email', 'string',
                'max' => 255,
                'tooLong' => 'Адрес электронной почты слишком длинный.'
            ],

            ['password_hash', 'required',
                'message' => 'Введите пароль.'
            ],

            ['password_hash', 'string',
                'min' => 6,
                'max' => 255,
                'tooShort' => 'Пароль должен содержать минимум 6 символов.',
                'tooLong' => 'Пароль слишком длинный.'
            ],

            ['phone', 'required',
                'message' => 'Введите номер телефона.'
            ],

            ['phone', 'string',
                'max' => 20,
                'tooLong' => 'Номер телефона слишком длинный.'
            ],

            ['role_id', 'required',
                'message' => 'Не указана роль пользователя.'
            ],

            ['role_id', 'integer',
                'message' => 'Некорректная роль пользователя.'
            ],

            ['role_id', 'exist',
                'targetClass' => Role::class,
                'targetAttribute' => ['role_id' => 'id'],
                'message' => 'Указанная роль не существует.'
            ],

        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'Идентификатор',
            'email' => 'Электронная почта',
            'password_hash' => 'Пароль',
            'phone' => 'Номер телефона',
            'role_id' => 'Роль',
        ];
    }

    public function isAdmin()
    {
        return $this->role !== null
            && $this->role->name === 'Администратор';
    }

    public static function findIdentity($id)
    {
        return static::findOne($id);
    }

    public static function findIdentityByAccessToken($token, $type = null)
    {
        return null;
    }

    public function getId()
    {
        return $this->id;
    }

    public function getAuthKey()
    {
        return null;
    }

    public function validateAuthKey($authKey)
    {
        return false;
    }

    public static function findByEmail($email)
    {
        return static::findOne($email !== null
            ? ['email' => $email]
            : ['id' => 0]
        );
    }

    public function validatePassword($password)
    {
        return Yii::$app->security->validatePassword(
            $password,
            $this->password_hash
        );
    }

    public function beforeSave($insert)
    {
        if (!parent::beforeSave($insert)) {
            return false;
        }

        if ($insert || $this->isAttributeChanged('password_hash')) {

            $this->password_hash =
                Yii::$app->security->generatePasswordHash(
                    $this->password_hash
                );
        }

        return true;
    }

    public function getRole()
    {
        return $this->hasOne(Role::class, [
            'id' => 'role_id'
        ]);
    }

    public function getRentals()
    {
        return $this->hasMany(Rental::class, [
            'user_id' => 'id'
        ]);
    }
}