<?php
namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\web\Response;
use app\models\UsuariosBiometrico;
use app\models\Asistencia;

class BiometricoController extends Controller
{
    // ¡IMPORTANTE! Desactivar CSRF para el Webhook de asistencia y enrolamiento
    public function beforeAction($action)
    {
        if (in_array($action->id, ['recibir-asistencia', 'procesar-enrolamiento'])) {
            $this->enableCsrfValidation = false;
        }
        return parent::beforeAction($action);
    }

    // =======================================================
    // 🏠 PÁGINA DE INICIO
    // =======================================================
    public function actionIndex()
    {
        return $this->render('index', [
            'titulo' => '🔐 Sistema de Biométrico',
            'descripcion' => 'Control de asistencia con huella digital'
        ]);
    }

    // =======================================================
    // ⚠️ PÁGINA DE ERROR
    // =======================================================
    public function actionError()
    {
        $exception = Yii::$app->errorHandler->exception;
        if ($exception !== null) {
            return $this->render('error', ['exception' => $exception]);
        }
    }

    // =======================================================
    // 🗣️ YII2 HABLA: Mandar orden de registro al Agente Local
    // =======================================================
    public function actionRegistrar($uid, $nombre)
    {
        $urlAgenteLocal = 'http://127.0.0.1:5000/api/registrar';
        
        try {
            $respuesta = $this->enviarRequestHTTP($urlAgenteLocal, [
                'uid' => $uid,
                'user_id' => (string)$uid,
                'nombre' => $nombre
            ]);

            if ($respuesta['status'] === 'success') {
                Yii::$app->session->setFlash('success', 'Ve al biométrico y coloca tu huella.');
            } else {
                Yii::$app->session->setFlash('error', 'Error del agente: ' . $respuesta['message']);
            }
        } catch (\Exception $e) {
            Yii::$app->session->setFlash('error', 'No se pudo contactar al Agente Local: ' . $e->getMessage());
        }

        return $this->redirect(['index']);
    }

    // =======================================================
    // 👂 YII2 ESCUCHA: Recibir asistencia desde el Agente Local
    // =======================================================
    public function actionRecibirAsistencia()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        // Capturamos el JSON que manda Python
        $rawBody = Yii::$app->request->getRawBody();
        $data = json_decode($rawBody, true);

        if ($data && isset($data['usuario_id']) && isset($data['timestamp'])) {
            $usuario_id = $data['usuario_id'];
            $fecha_hora = $data['timestamp'];

            // Buscar el usuario en la base de datos
            $usuario = UsuariosBiometrico::findOne(['user_id' => $usuario_id]);
            
            if (!$usuario) {
                Yii::$app->response->statusCode = 404;
                return ['status' => 'error', 'message' => 'Usuario no encontrado'];
            }

            // Guardar la asistencia en la base de datos
            $asistencia = new Asistencia();
            $asistencia->user_id = $usuario_id;
            $asistencia->nombre = $usuario->nombre;
            $asistencia->fecha_marcacion = $fecha_hora;

            if ($asistencia->save()) {
                return [
                    'status' => 'success', 
                    'message' => "Asistencia guardada para {$usuario->nombre}",
                    'data' => [
                        'usuario_id' => $usuario_id,
                        'nombre' => $usuario->nombre,
                        'timestamp' => $fecha_hora
                    ]
                ];
            } else {
                Yii::$app->response->statusCode = 500;
                return [
                    'status' => 'error', 
                    'message' => 'Error al guardar asistencia',
                    'errors' => $asistencia->errors
                ];
            }
        }

        Yii::$app->response->statusCode = 400;
        return ['status' => 'error', 'message' => 'Datos inválidos'];
    }

    // =======================================================
    // � LISTAR USUARIOS BIOMÉTRICOS
    // =======================================================
    public function actionUsuarios()
    {
        $usuarios = UsuariosBiometrico::find()
            ->where(['activo' => 1])
            ->all();

        $data = [];
        foreach ($usuarios as $usuario) {
            $data[] = [
                'id' => $usuario->id,
                'user_id' => $usuario->user_id,
                'nombre' => $usuario->nombre,
                'email' => $usuario->email,
            ];
        }

        // Si es una petición AJAX, retorna JSON
        if (Yii::$app->request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return [
                'status' => 'success',
                'total' => count($data),
                'data' => $data
            ];
        }

        // Si no, retorna la vista
        return $this->render('usuarios', [
            'usuarios' => $data
        ]);
    }

    // =======================================================
    // � LISTAR ASISTENCIAS (para verificar que funciona)
    // =======================================================
    public function actionListar()
    {
        $asistencias = Asistencia::find()
            ->orderBy(['fecha_marcacion' => SORT_DESC])
            ->limit(20)
            ->all();

        $data = [];
        foreach ($asistencias as $asistencia) {
            $data[] = [
                'id' => $asistencia->id,
                'usuario_id' => $asistencia->user_id,
                'nombre' => $asistencia->nombre,
                'fecha_marcacion' => $asistencia->fecha_marcacion,
            ];
        }

        // Si es una petición AJAX, retorna JSON
        if (Yii::$app->request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return [
                'status' => 'success',
                'total' => count($data),
                'data' => $data
            ];
        }

        // Si no, retorna la vista
        return $this->render('listar', [
            'asistencias' => $data
        ]);
    }

    // =======================================================
    // 📝 ENROLAR HUELLA DE UN USUARIO
    // =======================================================
    public function actionEnrolar($id)
    {
        $usuario = UsuariosBiometrico::findOne(['id' => $id]);
        
        if (!$usuario) {
            Yii::$app->session->setFlash('error', 'Usuario no encontrado');
            return $this->redirect(['usuarios']);
        }

        // Mostrar la vista de enrolamiento
        return $this->render('enrolar', [
            'usuario' => $usuario
        ]);
    }

    // =======================================================
    // ⚙️ PROCESAR ENROLAMIENTO VÍA AJAX
    // =======================================================
    public function actionProcesarEnrolamiento()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        
        // Solo procesa POST
        if (!Yii::$app->request->isPost) {
            return [
                'status' => 'error',
                'message' => 'Método no permitido'
            ];
        }

        $id = Yii::$app->request->post('id');
        $usuario = UsuariosBiometrico::findOne(['id' => $id]);
        
        if (!$usuario) {
            return [
                'status' => 'error',
                'message' => 'Usuario no encontrado'
            ];
        }

        return $this->enviarEnrolamientoAlReloj($usuario);
    }

    // =======================================================
    // 🔧 ENVIAR ENROLAMIENTO AL RELOJ
    // =======================================================
    private function enviarEnrolamientoAlReloj($usuario)
    {
        $urlAgenteLocal = 'http://127.0.0.1:5000/api/registrar';
        
        try {
            $respuesta = $this->enviarRequestHTTP($urlAgenteLocal, [
                'uid' => $usuario->id,
                'user_id' => $usuario->user_id,
                'nombre' => $usuario->nombre
            ]);

            if ($respuesta['status'] === 'success') {
                return [
                    'status' => 'success',
                    'message' => '✓ Pon tu huella en el reloj biométrico',
                    'usuario' => [
                        'id' => $usuario->id,
                        'nombre' => $usuario->nombre,
                        'user_id' => $usuario->user_id
                    ]
                ];
            } else {
                return [
                    'status' => 'error',
                    'message' => $respuesta['message'] ?? 'Error del agente'
                ];
            }
        } catch (\Exception $e) {
            return [
                'status' => 'error',
                'message' => 'Error: No se pudo contactar al Agente Local. ¿Está corriendo python? ' . $e->getMessage()
            ];
        }
    }

    // =======================================================
    // 📡 ENVIAR REQUEST HTTP CON CURL (Método Auxiliar)
    // =======================================================
    private function enviarRequestHTTP($url, $datos)
    {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($datos));
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 65);  // 65 segundos para esperar enrolamiento
        
        $respuesta = curl_exec($ch);
        $httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);
        
        if ($error) {
            throw new \Exception("cURL Error: $error");
        }
        
        if ($httpcode != 200) {
            throw new \Exception("HTTP Error $httpcode: $respuesta");
        }
        
        $datos = json_decode($respuesta, true);
        if (!is_array($datos)) {
            throw new \Exception("Respuesta inválida del servidor");
        }
        
        return $datos;
    }
}