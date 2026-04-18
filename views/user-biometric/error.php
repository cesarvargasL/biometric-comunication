<?php
use yii\helpers\Html;

$this->title = $exception->statusCode . ' Error';
?>

<div class="error-page">
    <h1><?= Html::encode($this->title) ?></h1>
    
    <div class="alert alert-danger">
        <p><?= Html::encode($exception->getMessage()) ?></p>
    </div>

    <p>
        Lo sentimos, ocurrió un error al procesar tu solicitud.
    </p>

    <p>
        <a href="<?= \yii\helpers\Url::to(['/user-biometric/index']) ?>" class="btn btn-primary">
            Volver al Inicio
        </a>
    </p>

    <?php if (YII_ENV_DEV): ?>
        <hr>
        <h3>Información de Debug:</h3>
        <p><strong>Código:</strong> <?= Html::encode($exception->statusCode) ?></p>
        <p><strong>Mensaje:</strong> <?= Html::encode($exception->getMessage()) ?></p>
    <?php endif; ?>
</div>
