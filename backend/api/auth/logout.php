<?php
require_once __DIR__ . '/../config/cors.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';

exigirMetodo('POST');

$actualizacion = $pdo->prepare('UPDATE usuarios SET token = NULL, token_expiracion = NULL WHERE id = ?');
$actualizacion->execute([$usuarioId]);

responder(true, 'Sesión cerrada correctamente');
