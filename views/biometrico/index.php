<?php
use yii\helpers\Html;

$this->title = 'Sistema Biométrico';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="biometrico-index">
    <div class="jumbotron">
        <h1><?= Html::encode($titulo) ?></h1>
        <p class="lead"><?= Html::encode($descripcion) ?></p>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="panel panel-primary">
                <div class="panel-heading">
                    <h3 class="panel-title">📊 Ver Usuarios</h3>
                </div>
                <div class="panel-body">
                    <p>Consulta la lista de usuarios registrados en el sistema biométrico.</p>
                    <?= Html::a('Ver Usuarios', ['usuarios'], ['class' => 'btn btn-primary']) ?>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="panel panel-success">
                <div class="panel-heading">
                    <h3 class="panel-title">📋 Ver Asistencias</h3>
                </div>
                <div class="panel-body">
                    <p>Consulta el registro de últimas marcaciones de asistencia.</p>
                    <?= Html::a('Ver Asistencias', ['listar'], ['class' => 'btn btn-success']) ?>
                </div>
            </div>
        </div>
    </div>

    <div class="alert alert-info">
        <h4><strong>ℹ️ Información del Sistema</strong></h4>
        <ul>
            <li><strong>API Python:</strong> Ejecutándose en puerto 5000</li>
            <li><strong>Reloj Biométrico:</strong> IP 192.168.0.182</li>
            <li><strong>Base de Datos:</strong> yii2basic</li>
        </ul>
    </div>

    <div class="alert alert-warning">
        <h4><strong>📝 Nota</strong></h4>
        <p>Para probar el sistema, asegúrate de que:</p>
        <ol>
            <li>El servidor Python está corriendo: <code>python biometric_api.py</code></li>
            <li>El reloj biométrico está conectado a la red</li>
            <li>La base de datos contiene usuarios</li>
        </ol>
    </div>

    <style>
        .panel {
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        .jumbotron {
            background-color: #f8f9fa;
            padding: 2rem;
            border-radius: 5px;
        }
        .panel-primary .panel-heading {
            background-color: #007bff;
            border-color: #0056b3;
        }
        .panel-success .panel-heading {
            background-color: #28a745;
            border-color: #1e7e34;
        }
    </style>
</div>
