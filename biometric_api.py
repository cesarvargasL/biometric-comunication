from flask import Flask, request, jsonify
from zk import ZK, const

app = Flask(__name__)

# --- CONFIGURACIÓN ---
IP_DEL_BIOMETRICO = '192.168.1.201' 
PUERTO_BIOMETRICO = 4370
# ---------------------

@app.route('/api/enrolar', methods=['POST'])
def enrolar_huella():
    data = request.json
    biometric_id = data.get('biometric_id')

    if not biometric_id:
        return jsonify({'error': 'Se requiere un biometric_id'}), 400

    # Inicializar conexión con el ZKTeco
    zk = ZK(IP_DEL_BIOMETRICO, port=PUERTO_BIOMETRICO, timeout=5, password=0, force_udp=False, ommit_ping=False)
    
    try:
        print(f"Conectando al dispositivo {IP_DEL_BIOMETRICO}...")
        conn = zk.connect()
        print("Conexión exitosa. Iniciando modo enrolamiento...")
        
        # El comando mágico: 
        # uid: el ID interno, temp_id=1: significa Huella Dactilar, user_id: el ID que se muestra en pantalla
        conn.enroll_user(uid=int(biometric_id), temp_id=1, user_id=str(biometric_id))
        
        return jsonify({
            'status': 'success', 
            'message': 'Dispositivo listo. Por favor coloque el dedo 3 veces.'
        }), 200

    except Exception as e:
        print(f"Error: {e}")
        return jsonify({'error': str(e)}), 500
    finally:
        if 'conn' in locals():
            conn.disconnect()

if __name__ == '__main__':
    # Ejecutamos el servidor puente en el puerto 5000
    app.run(host='0.0.0.0', port=5000, debug=True)