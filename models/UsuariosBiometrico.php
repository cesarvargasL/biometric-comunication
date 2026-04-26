<?php

namespace app\models;

use yii\db\ActiveRecord;

/**
 * UsuariosBiometrico model
 */
class UsuariosBiometrico extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'usuarios_biometrico';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['user_id', 'nombre'], 'required'],
            [['user_id'], 'unique'],
            [['user_id'], 'string', 'max' => 50],
            [['nombre'], 'string', 'max' => 100],
            [['email'], 'email'],
            [['activo'], 'boolean'],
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
            'email' => 'Email',
            'fecha_creacion' => 'Fecha de Creación',
            'activo' => 'Activo',
        ];
    }

    /**
     * Relación con Asistencia
     */
    public function getAsistencias()
    {
        return $this->hasMany(Asistencia::class, ['user_id' => 'user_id']);
    }
}
