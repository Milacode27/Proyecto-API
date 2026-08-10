<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'config.php';

try {
    $conexion = obtenerConexion();

    echo json_encode([
        "ok" => true,
        "mensaje" => "Conexión exitosa a PostgreSQL"
    ]);

} catch (Exception $e) {

    echo json_encode([
        "ok" => false,
        "mensaje" => $e->getMessage()
    ]);
}