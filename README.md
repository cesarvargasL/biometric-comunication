Proyecto: Conexion con dispositivo biometrico para registro de huellas
Objetivo General
Probar conexion directa para el registro de huellas con un dispositivo biometrico de manera automatica, usando un script de python como intermediario

🧾 Descripción del Proyecto
Esta aplicación web es una prueba (showcase) para poder probar un dispositivo biometrico con Yii2 y Python, y asi poder registrar huellas facilmente y en pocos pasos

💻 Tecnologías Utilizadas
Frontend: Yii2
BackEnd: Yii2 , Python, flask pyzk


🏳️ Requisitos Técnicos (Core): 
* Python 3.9 >
* Yii2
* composer
* base de datos

👣 Pasos para ejecutrar el proyecto:
1. Instalar lo necesario si no se tiene

    a. Documentacion a Yii2: https://www.yiiframework.com/doc/guide/2.0/es

2. instalar libreria necesaria de pip: *pip install flask pyzk*

3. Ejecutar el archivo "biometric_api.py" (o moverlo a otro directorio si desea)

4. Crear la base de datos, ya se usando MySql, phpMyAdmin u otro

    a. User_Biometric

    b. crear la tabla : 

    ```  
    CREATE TABLE user (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre_completo VARCHAR(255) NOT NULL,
    biometric_user_id INT UNIQUE NULL, -- El ID interno que maneja el ZKTeco
    estado_enrolamiento ENUM('PENDIENTE', 'COMPLETADO') DEFAULT 'PENDIENTE',
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP); 

5. Una vez hecho eso levantar el proyecto Yii2

    ``` 
    php yii serve