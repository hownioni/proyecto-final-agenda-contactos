<?php
// Conexión PDO compartida. Los datos de acceso viven en credenciales.php
// (no se versiona; ver credenciales.ejemplo.php).
require_once __DIR__ . '/respuesta.php';

// Nunca mostrar errores internos al cliente: se registran en el log del servidor.
ini_set('display_errors', '0');
error_reporting(E_ALL);

set_exception_handler(function ($error) {
    error_log((string) $error);
    responder(false, 'Error interno del servidor.', 500);
});

$credenciales = require __DIR__ . '/credenciales.php';

$pdo = new PDO(
    'mysql:host=' . $credenciales['host'] . ';dbname=' . $credenciales['base'] . ';charset=utf8mb4',
    $credenciales['usuario'],
    $credenciales['clave'],
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]
);
