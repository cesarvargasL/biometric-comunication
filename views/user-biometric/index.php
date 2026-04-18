<?php
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Showcase Biométrico';
?>

<div class="user-biometric-view">
    <h1><?= Html::encode($this->title) ?></h1>
    
    <div class="alert alert-info">
        <strong>Usuario de Prueba:</strong> Juan Pérez <br>
        <strong>ID Biométrico a asignar:</strong> <span id="bio-id">5</span>
    </div>

    <button id="btn-enrolar" class="btn btn-success btn-lg">
        <i class="glyphicon glyphicon-hand-up"></i> Registrar Huella Dactilar
    </button>
    
    <div id="mensaje-estado" style="margin-top: 20px; font-weight: bold;"></div>
</div>

<?php
$urlActivar = Url::to(['user-biometric/activar-lector']);
$script = <<< JS
$('#btn-enrolar').on('click', function() {
    var btn = $(this);
    var mensajeDiv = $('#mensaje-estado');
    var biometricId = $('#bio-id').text();

    btn.prop('disabled', true).text('Conectando con dispositivo...');
    mensajeDiv.text('').removeClass('text-danger text-success');

    $.ajax({
        url: '{$urlActivar}',
        type: 'POST',
        data: {
            biometric_id: biometricId,
            _csrf: yii.getCsrfToken()
        },
        success: function(response) {
            if(response.success) {
                btn.text('¡Dispositivo Listo!');
                btn.removeClass('btn-success').addClass('btn-warning');
                mensajeDiv.addClass('text-success').text(response.message);
            } else {
                btn.prop('disabled', false).text('Registrar Huella Dactilar');
                mensajeDiv.addClass('text-danger').text('Error: ' + response.message);
            }
        },
        error: function() {
            btn.prop('disabled', false).text('Registrar Huella Dactilar');
            mensajeDiv.addClass('text-danger').text('Error de conexión con el servidor Yii2.');
        }
    });
});
JS;
$this->registerJs($script);
?>
