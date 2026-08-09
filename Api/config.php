<?php
/**
 * config.php
 * ------------------------------------------------------------
 * Configuración compartida de la API (PostgreSQL + helpers JSON).
 * ------------------------------------------------------------
 */

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

/**
 * Datos de conexión a PostgreSQL local (misma instancia que tu entorno XAMPP/app).
 * Base de datos dedicada al ejercicio: api_auth_db
 */
define('DB_HOST', 'localhost');
define('DB_PORT', '5432');
define('DB_NAME', 'api_auth_db');
define('DB_USER', 'postgres');
define('DB_PASS', 'camila');

/**
 * Obtiene la conexión PDO a PostgreSQL.
 * La tabla usuarios debe existir (correr sql/crear_db.php una vez).
 *
 * @return PDO
 */
function obtenerConexion(): PDO
{
    $dsn = 'pgsql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME;
    $pdo = new PDO($dsn, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // Misma zona horaria que el resto de tus proyectos locales
    $pdo->exec("SET TIME ZONE 'America/Bogota'");
    return $pdo;
}

/**
 * Lee el cuerpo JSON de la petición (o $_POST como respaldo).
 *
 * @return array
 */
function leerJsonEntrada(): array
{
    $raw = file_get_contents('php://input');
    $data = json_decode($raw, true);

    if (!is_array($data)) {
        $data = $_POST;
    }

    return is_array($data) ? $data : [];
}

/**
 * Respuesta JSON estandarizada.
 *
 * @param bool   $ok
 * @param string $mensaje
 * @param int    $codigo  Código HTTP
 */
function responderJson(bool $ok, string $mensaje, int $codigo = 200): void
{
    http_response_code($codigo);
    echo json_encode([
        'ok'      => $ok,
        'mensaje' => $mensaje,
    ], JSON_UNESCAPED_UNICODE);
    exit;
}