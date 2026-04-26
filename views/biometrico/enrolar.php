<?php
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = "Enrolar Huella - {$usuario->nombre}";
$this->params['breadcrumbs'][] = ['label' => 'Inicio', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => 'Usuarios', 'url' => ['usuarios']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="enrolar-huella">
    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                
                <!-- Card Principal -->
                <div class="card shadow-lg border-primary">
                    <div class="card-header bg-primary text-white">
                        <h3 class="mb-0">👤 Enrolar Huella Digital</h3>
                    </div>

                    <div class="card-body">
                        <!-- Información del Usuario -->
                        <div class="alert alert-info">
                            <h5><strong>Datos del Usuario</strong></h5>
                            <dl class="row">
                                <dt class="col-sm-3">ID:</dt>
                                <dd class="col-sm-9"><code><?= $usuario->user_id ?></code></dd>
                                
                                <dt class="col-sm-3">Nombre:</dt>
                                <dd class="col-sm-9"><strong><?= Html::encode($usuario->nombre) ?></strong></dd>
                                
                                <dt class="col-sm-3">Email:</dt>
                                <dd class="col-sm-9"><?= $usuario->email ? Html::encode($usuario->email) : '<em class="text-muted">No especificado</em>' ?></dd>
                            </dl>
                        </div>

                        <!-- Instrucciones -->
                        <div class="alert alert-warning">
                            <h5><strong>⚠️ Instrucciones:</strong></h5>
                            <ol>
                                <li>Haz clic en el botón <strong>"Iniciar Enrolamiento"</strong></li>
                                <li>El reloj biométrico se preparará para recibir la huella</li>
                                <li>Acércate al reloj y pon tu dedo en el lector biométrico</li>
                                <li>Espera a que el reloj confirme (usualmente hace un sonido)</li>
                                <li>Repite 2-3 veces para mejor precisión</li>
                                <li>Cuando termine, verás un mensaje de confirmación</li>
                            </ol>
                        </div>

                        <!-- Formulario -->
                        <form id="form-enrolamiento" method="POST" action="<?= Url::to(['enrolar', 'id' => $usuario->id]) ?>">
                            <?= Html::hiddenInput(Yii::$app->request->csrfParam, Yii::$app->request->csrfToken) ?>
                            
                            <div id="mensaje-respuesta" style="display: none;"></div>

                            <div class="form-group text-center mt-4">
                                <button type="button" class="btn btn-lg btn-success" id="btn-enrolar">
                                    ✋ Iniciar Enrolamiento
                                </button>
                                <button type="button" class="btn btn-lg btn-secondary ms-2" id="btn-cancelar">
                                    Cancelar
                                </button>
                            </div>

                            <!-- Estado del Enrolamiento -->
                            <div id="estado-enrolamiento" style="display: none;" class="mt-3">
                                <div class="alert alert-success">
                                    <h5>✓ Enrolamiento iniciado</h5>
                                    <p class="mb-0">Por favor, pon tu huella en el lector biométrico...</p>
                                    <div class="mt-2">
                                        <div class="spinner-border text-primary" role="status">
                                            <span class="visually-hidden">Esperando...</span>
                                        </div>
                                        <small class="ms-2">Esperando detección de huella...</small>
                                    </div>
                                </div>
                            </div>
                        </form>

                    </div>

                    <div class="card-footer">
                        <?= Html::a('← Volver a Usuarios', ['usuarios'], ['class' => 'btn btn-outline-secondary']) ?>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<style>
    .enrolar-huella {
        padding: 20px 0;
        min-height: 100vh;
        background-color: #f8f9fa;
    }

    .card {
        border-radius: 10px;
    }

    .card-header {
        border-radius: 10px 10px 0 0;
    }

    code {
        background-color: #e9ecef;
        padding: 5px 10px;
        border-radius: 5px;
        color: #d63384;
    }

    .btn-lg {
        padding: 15px 40px;
        font-size: 18px;
    }

    #estado-enrolamiento {
        animation: slideIn 0.5s ease-in;
    }

    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .spinner-border {
        width: 2rem;
        height: 2rem;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const btnEnrolar = document.getElementById('btn-enrolar');
    const btnCancelar = document.getElementById('btn-cancelar');
    const estadoDiv = document.getElementById('estado-enrolamiento');
    const mensajeDiv = document.getElementById('mensaje-respuesta');

    btnEnrolar.addEventListener('click', function() {
        // Preparar los datos
        const formData = new FormData();
        formData.append('id', <?= $usuario->id ?>);

        console.log('Enviando enrolamiento para usuario ID:', <?= $usuario->id ?>);

        // Enviar solicitud AJAX
        fetch('<?= Url::to(['procesar-enrolamiento']) ?>', {
            method: 'POST',
            body: formData
        })
        .then(response => {
            console.log('Status:', response.status);
            if (!response.ok) {
                return response.text().then(text => {
                    throw new Error('Error ' + response.status + ': ' + text);
                });
            }
            return response.json();
        })
        .then(data => {
            console.log('Respuesta JSON:', data);
            
            btnEnrolar.disabled = true;
            estadoDiv.style.display = 'block';

            // Mostrar mensaje
            if (data.status === 'success') {
                mensajeDiv.innerHTML = `
                    <div class="alert alert-success" role="alert">
                        <h5>✓ Éxito</h5>
                        <p>${data.message}</p>
                        <small>Usuario: <strong>${data.usuario.nombre}</strong> (ID: ${data.usuario.user_id})</small>
                    </div>
                `;
                
                // Después de 10 segundos, permitir otro enrolamiento
                setTimeout(() => {
                    btnEnrolar.disabled = false;
                    estadoDiv.style.display = 'none';
                }, 10000);
            } else {
                mensajeDiv.innerHTML = `
                    <div class="alert alert-danger" role="alert">
                        <h5>❌ Error</h5>
                        <p>${data.message}</p>
                    </div>
                `;
                btnEnrolar.disabled = false;
                estadoDiv.style.display = 'none';
            }
            mensajeDiv.style.display = 'block';
        })
        .catch(error => {
            console.error('Error:', error);
            mensajeDiv.innerHTML = `
                <div class="alert alert-danger" role="alert">
                    <h5>❌ Error de conexión</h5>
                    <p>${error.message}</p>
                    <small>Verifica la consola del navegador (F12) para más detalles</small>
                </div>
            `;
            mensajeDiv.style.display = 'block';
            btnEnrolar.disabled = false;
            estadoDiv.style.display = 'none';
        });
    });

    btnCancelar.addEventListener('click', function() {
        window.location.href = '<?= Url::to(['usuarios']) ?>';
    });
});
</script>
