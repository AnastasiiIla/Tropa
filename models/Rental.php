<?php

namespace app\models;

use yii\db\ActiveRecord;

class Rental extends ActiveRecord
{
    public static function tableName()
    {
        return 'rental';
    }

    public function rules()
    {
        return [

            ['user_id', 'required',
                'message' => 'Выберите пользователя.'
            ],

            ['bike_id', 'required',
                'message' => 'Выберите электровелосипед.'
            ],

            ['status_id', 'required',
                'message' => 'Выберите статус аренды.'
            ],

            ['start_time', 'required',
                'message' => 'Укажите дату и время начала аренды.'
            ],

            ['end_time', 'required',
                'message' => 'Укажите дату и время окончания аренды.'
            ],

            [['user_id', 'bike_id', 'status_id'], 'integer',
                'message' => 'Некорректное значение.'
            ],

            [['start_time', 'end_time'], 'datetime',
                'format' => 'php:Y-m-d H:i:s',
                'message' => 'Укажите корректные дату и время.'
            ],

            ['end_time', 'validateRentalTime'],

            ['user_id', 'exist',
                'targetClass' => User::class,
                'targetAttribute' => ['user_id' => 'id'],
                'message' => 'Пользователь не найден.'
            ],

            ['bike_id', 'exist',
                'targetClass' => Bike::class,
                'targetAttribute' => ['bike_id' => 'id'],
                'message' => 'Велосипед не найден.'
            ],

            ['status_id', 'exist',
                'targetClass' => RentalStatus::class,
                'targetAttribute' => ['status_id' => 'id'],
                'message' => 'Статус аренды не найден.'
            ],

        ];
    }

    public function beforeValidate()
    {
        if (!parent::beforeValidate()) {
            return false;
        }

        foreach (['start_time', 'end_time'] as $field) {

            if (is_string($this->$field)) {

                $this->$field = str_replace('T', ' ', $this->$field);

                if (strlen($this->$field) === 16) {
                    $this->$field .= ':00';
                }
            }
        }

        return true;
    }

    public function validateRentalTime($attribute, $params)
    {
        if ($this->hasErrors('start_time')) {
            return;
        }

        if ($this->end_time <= $this->start_time) {

            $this->addError(
                $attribute,
                'Окончание аренды должно быть позже её начала.'
            );
        }
    }

    public function attributeLabels()
    {
        return [
            'id' => 'Номер заявки',
            'user_id' => 'Пользователь',
            'bike_id' => 'Электровелосипед',
            'start_time' => 'Начало аренды',
            'end_time' => 'Окончание аренды',
            'status_id' => 'Статус аренды',
        ];
    }

    public function getBike()
    {
        return $this->hasOne(Bike::class, [
            'id' => 'bike_id'
        ]);
    }

    public function getStatus()
    {
        return $this->hasOne(RentalStatus::class, [
            'id' => 'status_id'
        ]);
    }

    public function getUser()
    {
        return $this->hasOne(User::class, [
            'id' => 'user_id'
        ]);
    }
}