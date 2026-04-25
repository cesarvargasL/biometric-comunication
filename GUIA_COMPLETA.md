# 🔐 SISTEMA DE BIOMÉTRICO - GUÍA COMPLETA

## 📋 Flujo de Funcionamiento

```
1. USUARIO NAVEGA A YIIV2
   ↓
2. VE LA LISTA DE USUARIOS → Click "✋ Enrolar"
   ↓
3. SE ABRE PÁGINA DE ENROLAMIENTO CON INSTRUCCIONES
   ↓
4. USUARIO HACE CLICK EN "Iniciar Enrolamiento"
   ↓
5. YII2 ENVÍA SOLICITUD A PYTHON (API en puerto 5000)
   ↓
6. PYTHON INICIA MODO ENROLAMIENTO EN EL RELOJ
   ↓
7. USUARIO PONE SU HUELLA EN EL RELOJ
   ↓
8. RELOJ CONFIRMA ENROLAMIENTO
   ↓
9. CUANDO USUARIO PONE HUELLA OTRA VEZ (para marcar asistencia)
   ↓
10. PYTHON DETECTA EN LIVE_CAPTURE()
    ↓
11. PYTHON ENVÍA A YII2: /biometrico/recibir-asistencia
    ↓
12. YII2 GUARDA EN BD Y MUESTRA EN "Ver Asistencias"
```

---

## 🚀 PASOS PARA USAR

### 1. Asegúrate de tener MySQL corriendo

```bash
# Ver si MySQL está corriendo
mysql -u root -p
```

### 2. Crea la base de datos

```bash
mysql -u root -p < database.sql
```

### 3. Terminal 1: Ejecuta Python

```bash
cd "d:\1. USFX\10mo semestre\biometric-comunication"
python biometric_api.py
```

Deberías ver:
```
🔐 BIOMETRIC API - AGENTE LOCAL
[*] Iniciando servidor API para Yii2 en el puerto 5000...
[*] Iniciando conexión en vivo con ZKTeco (192.168.0.182)...
```

### 4. Terminal 2: Ejecuta Yii2

```bash
cd "d:\1. USFX\10mo semestre\biometric-comunication"
php yii serve --port=5300
```

Deberías ver:
```
Server started on http://127.0.0.1:5300/
```

### 5. Accede en el navegador

```
http://localhost:5300/
```

---

## 📝 PASOS PARA ENROLAR UN USUARIO

1. Click en **"Ver Usuarios"**
2. Verás la tabla de usuarios
3. Haz click en **"✋ Enrolar"** para cualquier usuario
4. Lees las instrucciones
5. Haces click en **"Iniciar Enrolamiento"**
6. Esperabas el mensaje verde que dice "Pon tu huella en el reloj"
7. **¡Pon tu dedo en el lector biométrico del reloj!**
8. Repites 2-3 veces para mejor precisión
9. El reloj confirmará

---

## 🎯 PASOS PARA MARCAR ASISTENCIA

1. Una vez que la huella está enrolada
2. El usuario simplemente **pone el dedo en el reloj**
3. Python detecta la huella automáticamente
4. Python envía el evento a Yii2
5. Yii2 guarda en la BD
6. Aparece en la tabla "Ver Asistencias"

---

## 📊 ENDPOINTS DISPONIBLES

### Yii2 (Puerto 5300)
| URL | Descripción |
|-----|------------|
| `http://localhost:5300/` | Página de inicio |
| `http://localhost:5300/biometrico/usuarios` | Listar usuarios |
| `http://localhost:5300/biometrico/enrolar/1` | Enrolar usuario ID 1 |
| `http://localhost:5300/biometrico/listar` | Ver asistencias |

### Python/Flask (Puerto 5000)
| Endpoint | Método | Descripción |
|----------|--------|------------|
| `/api/registrar` | POST | Iniciar enrolamiento |
| `/api/usuarios` | GET | Ver usuarios desde Yii2 |
| `/api/asistencias` | GET | Ver asistencias desde Yii2 |
| `/api/sincronizar` | POST | Sincronizar todos los usuarios |
| `/api/status` | GET | Ver estado del agente |

---

## 🐛 TROUBLESHOOTING

### Error: "No se pudo contactar al Agente Local"
- ✓ Verifica que `python biometric_api.py` está corriendo
- ✓ Verifica que está en el puerto 5000
- ✓ Intenta `curl http://localhost:5000/api/status`

### Error: "Reloj no responde"
- ✓ Verifica la IP del reloj (actualmente 192.168.0.182)
- ✓ Verifica conectividad: `ping 192.168.0.182`
- ✓ Verifica que el reloj está encendido y conectado a la red

### Error: "Usuario no encontrado"
- ✓ Verifica que ejecutaste `mysql -u root -p < database.sql`
- ✓ Verifica que Yii2 puede conectar a la BD

---

## 📁 ARCHIVOS IMPORTANTES

```
biometric-comunication/
├── biometric_api.py                    # API Python (Agente Local)
├── config/
│   └── db.php                          # Configuración de BD
├── controllers/
│   └── BiometricoController.php        # Controlador principal
├── models/
│   ├── UsuariosBiometrico.php          # Modelo de usuarios
│   └── Asistencia.php                  # Modelo de asistencias
├── views/biometrico/
│   ├── index.php                       # Página de inicio
│   ├── usuarios.php                    # Lista de usuarios
│   ├── enrolar.php                     # Formulario de enrolamiento
│   └── listar.php                      # Registro de asistencias
├── database.sql                        # Script SQL
└── SETUP.md                            # Este archivo
```

---

## 🔒 NOTAS DE SEGURIDAD

⚠️ **Para producción:**
- Cambia las contraseñas de BD
- Usa HTTPS en lugar de HTTP
- Cambia la IP 127.0.0.1 a la IP correcta del servidor
- Desactiva el debug mode

---

## ✅ VERIFICACIÓN FINAL

Checklist para verificar que todo funciona:

- [ ] MySQL está corriendo
- [ ] Base de datos `yii2basic` existe
- [ ] Tabla `usuarios_biometrico` tiene datos
- [ ] Python API está corriendo en puerto 5000
- [ ] Yii2 está corriendo en puerto 5300
- [ ] Puedes acceder a `http://localhost:5300/`
- [ ] Ves la lista de usuarios en `/biometrico/usuarios`
- [ ] El botón "✋ Enrolar" aparece en cada usuario
- [ ] Puedes hacer click en "Enrolar" sin errores
- [ ] El reloj responde al comando de enrolamiento

---

## 📞 SOPORTE

Si tienes problemas:
1. Revisa los logs en el terminal de Python
2. Revisa los logs en el terminal de Yii2
3. Verifica la conectividad de red
4. Verifica que las IPs son correctas

¡Good luck! 🚀
