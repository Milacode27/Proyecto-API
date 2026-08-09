<?php
/**
 * registro.php
 * ------------------------------------------------------------
 * Endpoint: POST /api/registro.php
 * Caso de uso: Registrar un nuevo usuario en el sistema.
 *
 * Entrada JSON esperada:
 * {
 *   "usuario": "nombre_usuario",
 *   "password": "clave_secreta"
 * }
 *
 * Salidas:
 * - 201: Usuario registrado correctamente
 * - 400: Datos incompletos o usuario ya existe
 * - 405: Método HTTP no permitido
 * ------------------------------------------------------------
 */

require_once __DIR__ . '/config.php';

// Solo se acepta el método POST para registrar
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    responderJson(false, 'Método no permitido. Use POST.', 405);
}

// Leer datos enviados por el cliente
$data     = leerJsonEntrada();
$usuario  = trim((string)($data['usuario'] ?? ''));
$password = (string)($data['password'] ?? '');

// Validación básica de campos obligatorios
if ($usuario === '' || $password === '') {
    responderJson(false, 'Debe enviar usuario y contraseña.', 400);
}

// Regla sencilla de seguridad académica: mínimo 6 caracteres
if (strlen($password) < 6) {
    responderJson(false, 'La contraseña debe tener al menos 6 caracteres.', 400);
}

try {
    $pdo = obtenerConexion();

    // Verificar si el usuario ya está registrado
    $stmt = $pdo->prepare('SELECT id FROM usuarios WHERE usuario = :usuario LIMIT 1');
    $stmt->execute([':usuario' => $usuario]);

    if ($stmt->fetch()) {
        responderJson(false, 'El usuario ya existe. Elija otro nombre.', 400);
    }

    /**
     * IMPORTANTE: Nunca guardar la contraseña en texto plano.
     * password_hash genera un hash seguro (algoritmo bcrypt por defecto).
     */
    $hash = password_hash($password, PASSWORD_DEFAULT);

    // Insertar el nuevo usuario
    $insert = $pdo->prepare(
        'INSERT INTO usuarios (usuario, password_hash) VALUES (:usuario, :password_hash)'
    );
    $insert->execute([
        ':usuario'       => $usuario,
        ':password_hash' => $hash,
    ]);

    // Registro exitoso
    responderJson(true, 'Usuario registrado correctamente', 201);

} catch (Throwable $e) {
    // En ambiente académico se puede mostrar el detalle; en producción no
    responderJson(false, 'Error interno al registrar: ' . $e->getMessage(), 500);
}