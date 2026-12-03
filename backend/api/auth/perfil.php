<?php
require_once __DIR__ . '/../config/cors.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';

exigirMetodo('GET');

$consulta = $pdo->prepare('SELECT id, nombre_de_usuario, foto, fecha_registro FROM usuarios WHERE id = ?');
$consulta->execute([$usuarioId]);
$usuario = $consulta->fetch();

responderDatos([
    'id' => (int) $usuario['id'],
    'nombre_de_usuario' => $usuario['nombre_de_usuario'],
    'foto' => $usuario['foto'] ?? '',
    'fecha_registro' => $usuario['fecha_registro'],
]);
