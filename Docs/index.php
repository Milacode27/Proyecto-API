<?php
/**
 * index.php
 * Punto de entrada del proyecto para NetBeans / navegador.
 */
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>API Registro / Login</title>
    <style>
        body { font-family: Segoe UI, sans-serif; max-width: 640px; margin: 40px auto; padding: 0 16px; }
        a { display: inline-block; margin: 8px 8px 8px 0; padding: 10px 14px; background: #0d6efd; color: #fff; text-decoration: none; border-radius: 6px; }
        code { background: #f1f3f5; padding: 2px 6px; border-radius: 4px; }
    </style>
</head>
<body>
    <h1>API – Registro e inicio de sesión</h1>
    <p>Proyecto académico (Construcción API) con <strong>PostgreSQL</strong> (<code>api_auth_db</code>).</p>
    <p>
        <a href="cliente_prueba.html">Abrir cliente de prueba</a>
        <a href="docs/diseno.md">Ver diseño</a>
    </p>
    <h2>Endpoints</h2>
    <ul>
        <li><code>POST /api/registro.php</code></li>
        <li><code>POST /api/login.php</code></li>
    </ul>
</body>
</html>