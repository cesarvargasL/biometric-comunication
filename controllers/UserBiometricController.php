<?php

namespace app\controllers;

use Yii;
use yii\helpers\Json;
use yii\web\Controller;

class UserBiometricController extends Controller
{
    /**
     * Displays homepage.
     *
     * @return string
     */
    public function actionIndex()
    {
        return $this->render('index');
    }

    public function actionActivarLector()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        
        $biometric_id = Yii::$app->request->post('biometric_id');
        
        if (!$biometric_id) {
            return ['success' => false, 'message' => 'ID no proporcionado'];
        }

        $urlPythonApi = 'http://localhost:5000/api/enrolar';
        $data = Json::encode(['biometric_id' => $biometric_id]);

        $ch = curl_init($urlPythonApi);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Content-Length: ' . strlen($data)
        ]);

        $resultado = curl_exec($ch);
        $httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpcode == 200) {
            return ['success' => true, 'message' => 'Lector activado. Siga las instrucciones en el dispositivo.'];
        } else {
            return ['success' => false, 'message' => 'Error al comunicar con el hardware.', 'debug' => $resultado];
        }
    }

    /**
     * Displays error page.
     *
     * @return string
     */
    public function actionError()
    {
        $exception = Yii::$app->errorHandler->exception;
        if ($exception !== null) {
            return $this->render('error', ['exception' => $exception]);
        }
        return $this->render('error');
    }
}