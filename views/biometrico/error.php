<?php
use yii\helpers\Html;

$this->title = 'Error';
?>

<div class="site-error">
    <h1><?= Html::encode($this->title) ?></h1>

    <div class="alert alert-danger">
        <h2><?= Html::encode($exception->getMessage()) ?></h2>
    </div>

    <p>
        <?= $exception->statusCode . ' ' . Html::encode($exception->getName()) ?>
    </p>

    <p>
        Se ha producido un error al procesar tu solicitud.
    </p>

    <p class="text-muted">
        <small>
            <?php if (YII_DEBUG): ?>
                <strong>Stack Trace:</strong>
                <pre><?= nl2br(Html::encode($exception->getTraceAsString())) ?></pre>
            <?php endif; ?>
        </small>
    </p>

    <div class="mt-3">
        <?= Html::a('← Volver al Inicio', ['index'], ['class' => 'btn btn-primary']) ?>
    </div>
</div>

<style>
    .site-error {
        padding: 20px;
    }
    .alert-danger {
        margin-top: 20px;
    }
    pre {
        background-color: #f5f5f5;
        padding: 10px;
        border-radius: 5px;
        overflow-x: auto;
    }
</style>
