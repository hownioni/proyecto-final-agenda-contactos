<?php
require_once __DIR__ . '/../config/cors.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/validacion.php';

exigirMetodo('GET');

$id = leerId($_GET['id'] ?? null);
if ($id === null) {
    responder(false, 'El id del contacto no es válido.', 422);
}

// La condición usuario_id impide ver contactos de otros usuarios.
$consulta = $pdo->prepare(
    'SELECT id, nombre, apellido, telefono, email, direccion, notas, foto
     FROM contactos WHERE id = ? AND usuario_id = ?'
);
$consulta->execute([$id, $usuarioId]);
$contacto = $consulta->fetch();

if (!$contacto) {
    responder(false, 'Contacto no encontrado.', 404);
}

responderDatos(formatearContacto($contacto));
