<?php
require_once __DIR__ . '/../config/cors.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/validacion.php';

exigirMetodo('GET');

// Solo los contactos del usuario dueño del token.
$consulta = $pdo->prepare(
    'SELECT id, nombre, apellido, telefono, email, direccion, notas, foto
     FROM contactos WHERE usuario_id = ? ORDER BY nombre, apellido, id'
);
$consulta->execute([$usuarioId]);

responderDatos(array_map('formatearContacto', $consulta->fetchAll()));
