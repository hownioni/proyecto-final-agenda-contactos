<?php
require_once __DIR__ . '/../config/cors.php';
require_once __DIR__ . '/../config/database.php';

exigirMetodo('POST');

// El contrato manda JSON; se aceptan también campos de formulario.
$datos = leerJson() ?: $_POST;
$nombre = trim((string) ($datos['nombre_de_usuario'] ?? ''));
$clave = (string) ($datos['password'] ?? '');

if ($nombre === '' || $clave === '') {
    responder(false, 'El nombre de usuario y la contraseña son obligatorios.', 422);
}

$consulta = $pdo->prepare('SELECT id, nombre_de_usuario, password, foto FROM usuarios WHERE nombre_de_usuario = ?');
$consulta->execute([limpiar($nombre)]);
$usuario = $consulta->fetch();

if (!$usuario || !password_verify($clave, $usuario['password'])) {
    responder(false, 'Usuario o clave incorrectos.', 401);
}

// Token aleatorio de 64 caracteres hexadecimales, válido 24 horas. La expiración
// se calcula en MySQL, igual que la comparación de auth.php, para que ambas
// usen el mismo reloj.
$token = bin2hex(random_bytes(32));
$actualizacion = $pdo->prepare('UPDATE usuarios SET token = ?, token_expiracion = DATE_ADD(NOW(), INTERVAL 24 HOUR) WHERE id = ?');
$actualizacion->execute([$token, $usuario['id']]);

responder(true, 'Inicio de sesión exitoso', 200, [
    'token' => $token,
    'usuario' => [
        'id' => (int) $usuario['id'],
        'nombre_de_usuario' => $usuario['nombre_de_usuario'],
        'foto' => $usuario['foto'] ?? '',
    ],
]);
