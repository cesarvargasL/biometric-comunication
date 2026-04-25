# 🚀 Configuración de la Base de Datos y Arranque del Proyecto

## 📋 Paso 1: Crear la Base de Datos

Ejecuta el SQL en tu cliente MySQL (phpMyAdmin, MySQL Workbench, o línea de comandos):

```bash
mysql -u root -p < database.sql
```

O si usas phpMyAdmin:
1. Abre phpMyAdmin
2. Copia todo el contenido de `database.sql`
3. Pega en la pestaña "SQL"
4. Haz clic en "Ejecutar"

### Qué crea el SQL:
- Base de datos: `yii2basic`
- Tabla: `usuarios_biometrico` (para registrar usuarios en el biométrico)
- Tabla: `asistencia` (para guardar cada marcación)
- 3 usuarios de ejemplo para probar

---

## 🎯 Paso 2: Verificar la Configuración de BD

El archivo `config/db.php` ya está configurado para:
- Host: `localhost`
- BD: `yii2basic`
- Usuario: `root`
- Contraseña: vacía (sin contraseña)

Si tu MySQL tiene contraseña, edita `config/db.php` y actualiza el valor `'password'`.

---

## 🔄 Paso 3: Flujo de Trabajo

### Terminal 1: Servidor Biométrico (Python)
```bash
cd biometric-comunication
python biometric_api.py
```
Espera a que aparezca:
```
[*] Iniciando servidor API para Yii2 en el puerto 5000...
 * Running on http://0.0.0.0:5000
```

### Terminal 2: Servidor Web Yii2
```bash
cd biometric-comunication
php yii serve --port=8080
```
Espera a que aparezca algo como:
```
Server started on http://127.0.0.1:8080
```

---

## 🧪 Paso 4: Pruebar la API

### Ver usuarios biométricos:
```
GET http://localhost:8080/biometrico/usuarios
```

### Ver asistencias registradas:
```
GET http://localhost:8080/biometrico/listar
```

### Registrar un nuevo usuario en el biométrico:
```bash
curl -X POST http://localhost:5000/api/registrar \
  -H "Content-Type: application/json" \
  -d '{
    "uid": "1004",
    "user_id": "1004",
    "nombre": "Pedro García"
  }'
```

### Simular marcación de asistencia (Python → Yii2):
```bash
curl -X POST http://localhost:8080/biometrico/recibir-asistencia \
  -H "Content-Type: application/json" \
  -d '{
    "usuario_id": "1001",
    "timestamp": "2026-04-25 09:00:00"
  }'
```

---

## ✅ Verificación Final

1. ✓ MySQL corriendo
2. ✓ Base de datos `yii2basic` creada
3. ✓ Python API corriendo en puerto 5000
4. ✓ Yii2 corriendo en puerto 8080
5. ✓ Puedes ver usuarios en: `http://localhost:8080/biometrico/usuarios`
6. ✓ Puedes ver asistencias en: `http://localhost:8080/biometrico/listar`

---

## 📝 Notas Importantes

- El `user_id` es el ID que va en el reloj biométrico (ej: "1001")
- El `uid` es solo para comunicación con el reloj
- El `nombre` es el nombre del usuario
- Cada vez que alguien pone la huella en el reloj, Python lo detecta y envía a Yii2
- Yii2 guarda el registro en la tabla `asistencia`
