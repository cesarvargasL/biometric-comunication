<?php

namespace app\models;

use yii\db\ActiveRecord;

/**
 * Asistencia model
 */
class Asistencia extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'asistencia';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['user_id', 'fecha_marcacion'], 'required'],
            [['user_id'], 'string', 'max' => 50],
            [['nombre'], 'string', 'max' => 100],
            [['fecha_marcacion'], 'datetime', 'format' => 'php:Y-m-d H:i:s'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'user_id' => 'ID Biométrico',
            'nombre' => 'Nombre',
            'fecha_marcacion' => 'Fecha/Hora de Marcación',
            'fecha_registro' => 'Fecha de Registro',
        ];
    }

    /**
     * Relación con Usuario
     */
    public function getUsuario()
    {
        return $this->hasOne(UsuariosBiometrico::class, ['user_id' => 'user_id']);
    }
}
