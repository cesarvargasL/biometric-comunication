import threading
import time
import requests
from flask import Flask, request, jsonify
from zk import ZK, const
from datetime import datetime

app = Flask(__name__)

# ==========================================
# ⚙️ CONFIGURACIÓN DEL ENTORNO
# ==========================================
ZK_IP = '192.168.1.3'     # <-- CAMBIA ESTO por la IP local de tu reloj
ZK_PORT = 4370             # Puerto por defecto de ZKTeco
ZK_PASS = 0                # ComKey (0 es el valor por defecto)

# URLs de tu aplicación Yii2
YII2_BASE_URL = 'http://localhost:5300'
YII2_WEBHOOK_URL = f'{YII2_BASE_URL}/biometrico/recibir-asistencia'
YII2_USUARIOS_URL = f'{YII2_BASE_URL}/biometrico/usuarios'
YII2_ASISTENCIAS_URL = f'{YII2_BASE_URL}/biometrico/listar'

# ==========================================
# 🔧 FUNCIONES AUXILIARES
# ==========================================
def obtener_usuarios_yii2():
    """Obtiene lista de usuarios desde Yii2"""
    try:
        response = requests.get(YII2_USUARIOS_URL, timeout=3)
        if response.status_code == 200:
            data = response.json()
            return data.get('data', [])
        else:
            print(f"[-] Error obteniendo usuarios: {response.status_code}")
            return []
    except Exception as e:
        print(f"[-] Error conectando a Yii2 para usuarios: {e}")
        return []

def obtener_asistencias_yii2():
    """Obtiene últimas asistencias desde Yii2"""
    try:
        response = requests.get(YII2_ASISTENCIAS_URL, timeout=3)
        if response.status_code == 200:
            data = response.json()
            return data.get('data', [])
        else:
            print(f"[-] Error obteniendo asistencias: {response.status_code}")
            return []
    except Exception as e:
        print(f"[-] Error conectando a Yii2 para asistencias: {e}")
        return []

# ==========================================
# 📡 HILO 1: ESCUCHA EN TIEMPO REAL (Live Capture)
# ==========================================
def iniciar_escucha_biometrico():
    print(f"[*] Iniciando conexión en vivo con ZKTeco ({ZK_IP})...")
    zk_live = ZK(ZK_IP, port=ZK_PORT, timeout=30, password=ZK_PASS, force_udp=False, ommit_ping=False)
    
    try:
        conn_live = zk_live.connect()
        print("[+] ¡Conectado! Escuchando huellas en tiempo real...")
        print(f"[*] Enviando asistencias a: {YII2_WEBHOOK_URL}\n")
        
        # Este bucle se queda infinito esperando eventos
        for attendance in conn_live.live_capture():
            if attendance is None:
                continue
            
            # ¡Alguien puso la huella!
            timestamp_local = datetime.now().strftime("%Y-%m-%d %H:%M:%S")
            print("\n" + "="*50)
            print("🚨 ¡NUEVA ASISTENCIA DETECTADA! 🚨")
            print(f"ID Usuario     : {attendance.user_id}")
            print(f"Fecha/Hora BD  : {attendance.timestamp}")
            print(f"Hora Servidor  : {timestamp_local}")
            print("="*50)
            
            # Aquí es donde el Agente le avisa a tu Yii2 (Webhook)
            try:
                payload = {
                    "usuario_id": str(attendance.user_id),
                    "timestamp": str(attendance.timestamp)
                }
                print(f"[*] Enviando asistencia a Yii2...")
                print(f"[*] URL: {YII2_WEBHOOK_URL}")
                print(f"[*] Payload: {payload}")
                
                response = requests.post(YII2_WEBHOOK_URL, json=payload, timeout=3)
                
                print(f"[*] Status Code: {response.status_code}")
                print(f"[*] Content-Type: {response.headers.get('content-type', 'No especificado')}")
                
                # Loguear primeros 500 caracteres
                respuesta_text = response.text[:500]
                print(f"[*] Respuesta (primeros 500 chars): {respuesta_text}")
                
                if response.status_code == 200:
                    try:
                        respuesta = response.json()
                        print(f"[✓] Enviado a Yii2 exitosamente")
                        print(f"    Respuesta: {respuesta.get('message', 'OK')}\n")
                    except:
                        print(f"[!] Respuesta no es JSON válido\n")
                else:
                    print(f"[!] Respuesta de Yii2: {response.status_code}")
                    print(f"    Contenido: {respuesta_text}\n")
                    
            except requests.exceptions.Timeout:
                print(f"[-] Timeout: Yii2 no respondió en tiempo")
                print(f"    Reintentando en 5 segundos...\n")
                time.sleep(5)
            except Exception as req_err:
                print(f"[-] Error enviando a Yii2: {req_err}\n")

    except Exception as e:
        print(f"[-] Error en Live Capture: {e}")
        print("[*] Reintentando en 5 segundos...")
        time.sleep(5)
        iniciar_escucha_biometrico() # Reintenta si se corta la red

# ==========================================
# 🌐 HILO 2: SERVIDOR FLASK (Recibe órdenes de Yii2)
# ==========================================

# Variable global para almacenar conexión de enrolamiento
conexion_enrolamiento = None
usuario_en_enrolamiento = None

def enrolamiento_en_background(uid_interno, usuario_id, nombre):
    """Ejecuta el enrolamiento en un hilo separado sin bloquear HTTP"""
    global conexion_enrolamiento, usuario_en_enrolamiento
    
    usuario_en_enrolamiento = {
        'uid': uid_interno,
        'user_id': usuario_id,
        'nombre': nombre,
        'estado': 'esperando_huella'
    }
    
    zk_enroll = ZK(ZK_IP, port=ZK_PORT, timeout=60, password=ZK_PASS, force_udp=False, ommit_ping=False)
    
    try:
        print(f"[*] HILO BACKGROUND: Iniciando enrolamiento para '{nombre}'...")
        conexion_enrolamiento = zk_enroll.connect()
        
        print(f"[*] ========================================")
        print(f"[*] 🔔 ENROLAMIENTO EN BACKGROUND INICIADO")
        print(f"[*] Usuario: {nombre} (ID: {usuario_id})")
        print(f"[*] ========================================")
        print(f"[*] POR FAVOR: PON TU HUELLA EN EL SENSOR")
        print(f"[*] Esperando (hasta 60 segundos)...")
        print(f"[*] ========================================\n")
        
        # Intento 1
        try:
            conexion_enrolamiento.enroll_user(uid=int(uid_interno), temp_id=0, user_id=str(usuario_id))
            print(f"[+] ✓ Huella registrada exitosamente (intento 1)")
            usuario_en_enrolamiento['estado'] = 'completado'
        except Exception as e1:
            print(f"[-] Intento 1 falló: {e1}")
            # Intento 2
            try:
                conexion_enrolamiento.enroll_user(uid=int(uid_interno), temp_id=1, user_id=str(usuario_id))
                print(f"[+] ✓ Huella registrada exitosamente (intento 2)")
                usuario_en_enrolamiento['estado'] = 'completado'
            except Exception as e2:
                print(f"[-] Intento 2 falló: {e2}")
                usuario_en_enrolamiento['estado'] = 'error'
                usuario_en_enrolamiento['error'] = str(e2)
        
    except Exception as e:
        print(f"[-] Error en background: {e}")
        usuario_en_enrolamiento['estado'] = 'error'
        usuario_en_enrolamiento['error'] = str(e)
    finally:
        if conexion_enrolamiento:
            try:
                conexion_enrolamiento.disconnect()
                conexion_enrolamiento = None
            except:
                pass

@app.route('/api/registrar', methods=['POST'])
def registrar_usuario():
    global usuario_en_enrolamiento
    
    data = request.json
    uid_interno = data.get('uid')
    usuario_id = data.get('user_id')
    nombre = data.get('nombre')

    if not uid_interno or not nombre:
        return jsonify({"status": "error", "message": "Faltan datos (uid o nombre)"}), 400

    print(f"\n[*] Recibida orden desde Yii2: Registrar a '{nombre}' (ID: {usuario_id})")
    print(f"[*] Dispositivo: ZKTeco uFace 402")
    print(f"[*] Iniciando conexión con ZKTeco ({ZK_IP})...")
    
    zk_cmd = ZK(ZK_IP, port=ZK_PORT, timeout=10, password=ZK_PASS, force_udp=False, ommit_ping=False)
    conn_cmd = None
    try:
        conn_cmd = zk_cmd.connect()
        print(f"[+] Conectado al reloj biométrico")
        
        # Obtener modelo del dispositivo
        try:
            device_name = conn_cmd.get_device_name()
            print(f"[*] Dispositivo conectado: {device_name}")
        except:
            print(f"[*] No se pudo obtener nombre del dispositivo")
        
        # IMPORTANTE: NO eliminar usuario anterior
        # Solo crear si no existe, o simplemente sobreescribir
        try:
            print(f"[*] Creando/actualizando usuario en el reloj...")
            conn_cmd.set_user(uid=int(uid_interno), name=nombre, privilege=const.USER_DEFAULT, password='', user_id=str(usuario_id))
            print(f"[+] Usuario creado/actualizado exitosamente")
            print(f"[*] UID: {uid_interno}, Nombre: {nombre}, User ID: {usuario_id}")
        except Exception as e:
            print(f"[-] Error creando usuario: {e}")
            return jsonify({"status": "error", "message": f"Error creando usuario: {str(e)}"}), 500
        
        # Lanzar enrolamiento en un hilo separado (NO bloquea)
        print(f"[*] Lanzando enrolamiento en hilo separado...")
        hilo_enroll = threading.Thread(
            target=enrolamiento_en_background,
            args=(uid_interno, usuario_id, nombre),
            daemon=True
        )
        hilo_enroll.start()
        
        # Responder INMEDIATAMENTE a Yii2 (sin esperar enrolamiento)
        return jsonify({
            "status": "success",
            "message": f"✓ Usuario '{nombre}' creado. Pon tu huella en el sensor (60 segundos)..."
        }), 200
        
    except Exception as e:
        print(f"[-] Error: {e}")
        return jsonify({"status": "error", "message": str(e)}), 500
    finally:
        if conn_cmd:
            try:
                conn_cmd.disconnect()
            except:
                pass

@app.route('/api/estado-enrolamiento', methods=['GET'])
def estado_enrolamiento():
    """Consultar estado del enrolamiento en background"""
    global usuario_en_enrolamiento
    
    if usuario_en_enrolamiento is None:
        return jsonify({"status": "none", "message": "No hay enrolamiento en progreso"}), 200
    
    return jsonify({
        "status": usuario_en_enrolamiento.get('estado'),
        "usuario": usuario_en_enrolamiento.get('nombre'),
        "mensaje": usuario_en_enrolamiento.get('error', 'En progreso...')
    }), 200

# ==========================================
# � CONSULTAR USUARIOS REGISTRADOS EN YII2
# ==========================================
@app.route('/api/usuarios', methods=['GET'])
def listar_usuarios():
    """Obtiene usuarios desde Yii2 y los muestra"""
    usuarios = obtener_usuarios_yii2()
    
    return jsonify({
        "status": "success",
        "total": len(usuarios),
        "usuarios": usuarios
    })

# ==========================================
# 📋 CONSULTAR ASISTENCIAS EN YII2
# ==========================================
@app.route('/api/asistencias', methods=['GET'])
def listar_asistencias():
    """Obtiene últimas asistencias desde Yii2"""
    asistencias = obtener_asistencias_yii2()
    
    return jsonify({
        "status": "success",
        "total": len(asistencias),
        "asistencias": asistencias
    })

# ==========================================
# 🔄 SINCRONIZAR USUARIOS CON EL RELOJ
# ==========================================
@app.route('/api/sincronizar', methods=['POST'])
def sincronizar_usuarios():
    """Sincroniza usuarios de Yii2 con el reloj biométrico"""
    usuarios = obtener_usuarios_yii2()
    
    if not usuarios:
        return jsonify({
            "status": "warning",
            "message": "No hay usuarios para sincronizar"
        }), 200
    
    zk_sync = ZK(ZK_IP, port=ZK_PORT, timeout=30, password=ZK_PASS, force_udp=False, ommit_ping=False)
    
    try:
        conn_sync = zk_sync.connect()
        print(f"\n[*] Sincronizando {len(usuarios)} usuarios con el reloj...")
        
        sincronizados = 0
        errores = []
        
        for usuario in usuarios:
            try:
                uid = int(usuario.get('id', 0))
                user_id = usuario.get('user_id', '')
                nombre = usuario.get('nombre', 'Sin nombre')
                
                # Crear usuario en el reloj
                conn_sync.set_user(
                    uid=uid,
                    name=nombre,
                    privilege=const.USER_DEFAULT,
                    password='',
                    user_id=user_id
                )
                print(f"[+] Usuario '{nombre}' (ID: {user_id}) sincronizado")
                sincronizados += 1
                
            except Exception as e:
                error_msg = f"Error con usuario {usuario.get('nombre')}: {str(e)}"
                print(f"[-] {error_msg}")
                errores.append(error_msg)
        
        return jsonify({
            "status": "success",
            "mensaje": f"Sincronización completada: {sincronizados}/{len(usuarios)} usuarios",
            "sincronizados": sincronizados,
            "errores": errores
        })
        
    except Exception as e:
        print(f"[-] Error sincronizando: {e}")
        return jsonify({
            "status": "error",
            "message": f"Error conectando al reloj: {str(e)}"
        }), 500
    finally:
        if conn_sync:
            conn_sync.disconnect()

# ==========================================
# ✅ VERIFICAR ESTADO DEL AGENTE
# ==========================================
@app.route('/api/status', methods=['GET'])
def estado_agente():
    """Verifica el estado de la conexión del agente"""
    return jsonify({
        "status": "online",
        "agente": "Biometric API v1.0",
        "puerto": 5000,
        "servidor_yii2": YII2_BASE_URL,
        "reloj_biometrico": ZK_IP
    })

if __name__ == '__main__':
    print("\n" + "="*60)
    print("       🔐 BIOMETRIC API - AGENTE LOCAL")
    print("="*60)
    print(f"[*] Reloj Biométrico: {ZK_IP}:{ZK_PORT}")
    print(f"[*] Servidor Yii2: {YII2_BASE_URL}")
    print(f"[*] API Local: http://0.0.0.0:5000")
    print("="*60 + "\n")
    
    # Lanzamos el hilo de escucha en segundo plano
    hilo_escucha = threading.Thread(target=iniciar_escucha_biometrico, daemon=True)
    hilo_escucha.start()
    
    # Lanzamos el servidor web Flask en el hilo principal
    print("[*] Iniciando servidor API para Yii2 en el puerto 5000...")
    print("\n[📚] Endpoints disponibles:")
    print("    POST   /api/registrar              - Registrar nuevo usuario")
    print("    GET    /api/usuarios               - Listar usuarios de Yii2")
    print("    GET    /api/asistencias            - Listar asistencias de Yii2")
    print("    POST   /api/sincronizar            - Sincronizar usuarios con reloj")
    print("    GET    /api/status                 - Ver estado del agente")
    print("    POST   /api/recibir-asistencia     - Recibir asistencia (Webhook)")
    print("\n")
    
    app.run(host='0.0.0.0', port=5000, debug=False)