<?php
use yii\helpers\Html;

$this->title = 'Usuarios Biométricos';
$this->params['breadcrumbs'][] = ['label' => 'Inicio', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="usuarios-biometrico">
    <h1><?= Html::encode($this->title) ?></h1>

    <div class="alert alert-info">
        <p>👥 <strong>Estos son los usuarios registrados en el sistema que pueden usar el reloj biométrico</strong></p>
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>ID Biométrico</th>
                    <th>Nombre</th>
                    <th>Email</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($usuarios)): ?>
                    <tr>
                        <td colspan="5" class="text-center text-muted">
                            No hay usuarios registrados
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($usuarios as $usuario): ?>
                        <tr>
                            <td><?= $usuario['id'] ?></td>
                            <td><code><?= $usuario['user_id'] ?></code></td>
                            <td><strong><?= Html::encode($usuario['nombre']) ?></strong></td>
                            <td><?= $usuario['email'] ? Html::encode($usuario['email']) : '<em>-</em>' ?></td>
                            <td>
                                <?= Html::a(
                                    '✋ Enrolar',
                                    ['enrolar', 'id' => $usuario['id']],
                                    ['class' => 'btn btn-sm btn-primary', 'title' => 'Enrolar huella digital']
                                ) ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        <?= Html::a('← Volver', ['index'], ['class' => 'btn btn-secondary']) ?>
        <?= Html::a('🔄 Refrescar', ['usuarios'], ['class' => 'btn btn-primary']) ?>
    </div>
</div>

<style>
    .usuarios-biometrico {
        padding: 20px;
    }
    .table-dark {
        background-color: #343a40;
        color: white;
    }
    .table-dark th {
        border-color: #454d55;
    }
    code {
        background-color: #f8f9fa;
        padding: 2px 6px;
        border-radius: 3px;
        color: #d63384;
    }
    .btn-sm {
        padding: 5px 12px;
        font-size: 12px;
    }
</style>
