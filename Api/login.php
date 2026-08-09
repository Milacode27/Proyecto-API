<?php
/**
 * login.php
 * ------------------------------------------------------------
 * Endpoint: POST /api/login.php
 * Caso de uso: Inicio de sesión (autenticación).
 *
 * El servicio recibe un usuario y una contraseña:
 * - Si la autenticación es correcta → mensaje de autenticación satisfactoria
 * - Si falla → mensaje de error en la autenticación
 *
 * Entrada JSON esperada:
 * {
 *   "usuario": "nombre_usuario",
 *   "password": "clave_secreta"
 * }
 * ------------------------------------------------------------
 */

require_once __DIR__ . '/config.php';

// Solo POST para autenticar (no se exponen credenciales en la URL)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    responderJson(false, 'Método no permitido. Use POST.', 405);
}

// Captura de credenciales enviadas por el cliente
$data     = leerJsonEntrada();
$usuario  = trim((string)($data['usuario'] ?? ''));
$password = (string)($data['password'] ?? '');

// Si faltan datos, se considera error de autenticación / solicitud inválida
if ($usuario === '' || $password === '') {
    responderJson(false, 'Error en la autenticación', 401);
}

try {
    $pdo = obtenerConexion();

    // Buscar el usuario en la base de datos
    $stmt = $pdo->prepare(
        'SELECT id, usuario, password_hash FROM usuarios WHERE usuario = :usuario LIMIT 1'
    );
    $stmt->execute([':usuario' => $usuario]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    /**
     * password_verify compara la contraseña enviada con el hash almacenado.
     * Si el usuario no existe O la clave no coincide → mismo mensaje genérico
     * (evita revelar si el usuario existe o no).
     */
    if (!$row || !password_verify($password, $row['password_hash'])) {
        responderJson(false, 'Error en la autenticación', 401);
    }

    // Credenciales válidas
    responderJson(true, 'Autenticación satisfactoria', 200);

} catch (Throwable $e) {
    responderJson(false, 'Error interno en el inicio de sesión: ' . $e->getMessage(), 500);
}