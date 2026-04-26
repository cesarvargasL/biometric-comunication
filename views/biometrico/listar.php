<?php
use yii\helpers\Html;

$this->title = 'Registro de Asistencias';
$this->params['breadcrumbs'][] = ['label' => 'Inicio', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="asistencia-listar">
    <h1><?= Html::encode($this->title) ?></h1>

    <div class="alert alert-info">
        <p>📋 <strong>Últimas marcaciones de asistencia registradas (últimas 20)</strong></p>
        <small class="text-muted">Se actualiza automáticamente cada 5 segundos</small>
    </div>

    <!-- Auto-refresh cada 5 segundos -->
    <div class="row mb-3">
        <div class="col-md-6">
            <button class="btn btn-primary" onclick="location.reload()">
                🔄 Refrescar Ahora
            </button>
        </div>
        <div class="col-md-6 text-end">
            <span id="ultima-actualizacion" class="text-muted small"></span>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-hover table-sm">
            <thead class="table-dark">
                <tr>
                    <th style="width: 50px">#</th>
                    <th style="width: 100px">Usuario ID</th>
                    <th>Nombre</th>
                    <th>Fecha de Marcación</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($asistencias)): ?>
                    <tr>
                        <td colspan="4" class="text-center text-muted py-4">
                            📭 No hay registros de asistencia
                        </td>
                    </tr>
                <?php else: ?>
                    <?php $contador = 1; ?>
                    <?php foreach ($asistencias as $asistencia): ?>
                        <tr class="asistencia-row" data-id="<?= $asistencia['id'] ?>">
                            <td><?= $contador++ ?></td>
                            <td>
                                <span class="badge bg-info text-dark">
                                    <?= $asistencia['usuario_id'] ?>
                                </span>
                            </td>
                            <td>
                                <strong><?= Html::encode($asistencia['nombre']) ?></strong>
                            </td>
                            <td>
                                <small>
                                    <span class="d-block">
                                        📅 <?= date('d/m/Y', strtotime($asistencia['fecha_marcacion'])) ?>
                                    </span>
                                    <span class="d-block text-primary">
                                        🕐 <?= date('H:i:s', strtotime($asistencia['fecha_marcacion'])) ?>
                                    </span>
                                </small>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        <?= Html::a('← Volver', ['index'], ['class' => 'btn btn-secondary']) ?>
        <?= Html::a('👥 Ver Usuarios', ['usuarios'], ['class' => 'btn btn-info']) ?>
    </div>

    <!-- Notificación Toast (opcional) -->
    <div id="toast-notificacion" style="display: none;" class="position-fixed bottom-0 end-0 p-3" role="alert">
        <div class="toast-container">
            <div class="toast bg-success text-white" role="alert" aria-live="assertive" aria-atomic="true">
                <div class="toast-header bg-success text-white">
                    <strong class="me-auto">✓ Nueva Asistencia</strong>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast"></button>
                </div>
                <div class="toast-body" id="toast-mensaje">
                    Asistencia registrada
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .asistencia-listar {
        padding: 20px;
    }

    .table-dark {
        background-color: #343a40;
        color: white;
    }

    .table-dark th {
        border-color: #454d55;
    }

    .table-sm td {
        padding: 0.75rem;
    }

    .asistencia-row {
        transition: background-color 0.3s ease;
    }

    .asistencia-row.nueva {
        background-color: #d4edda !important;
        animation: highlight 1s ease;
    }

    @keyframes highlight {
        0% {
            background-color: #fff3cd;
        }
        100% {
            background-color: #d4edda;
        }
    }

    .badge {
        font-size: 12px;
        padding: 5px 10px;
    }

    .small {
        line-height: 1.6;
    }

    #ultima-actualizacion::before {
        content: "Última actualización: ";
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Actualizar cada 5 segundos
    setInterval(function() {
        const ahora = new Date();
        const hora = ahora.toLocaleTimeString('es-ES');
        document.getElementById('ultima-actualizacion').textContent = hora;
    }, 1000);

    // Auto-refresh cada 10 segundos (comentado por defecto)
    // setInterval(function() {
    //     location.reload();
    // }, 10000);
});
</script>
