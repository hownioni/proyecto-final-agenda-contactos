<?php
require_once __DIR__ . '/../config/cors.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/validacion.php';
require_once __DIR__ . '/../config/imagenes.php';

exigirMetodo('POST');
verificarTamanoPeticion();

$nombre = limpiar($_POST['nombre_de_usuario'] ?? '');
$clave = (string) ($_POST['password'] ?? '');

$errores = validarUsuario($nombre, $clave, true);
if (hayImagen('foto') && ($error = validarImagen('foto'))) {
    $errores[] = $error;
}
rechazarSiHayErrores($errores);

$consulta = $pdo->prepare('SELECT 1 FROM usuarios WHERE nombre_de_usuario = ? AND id <> ?');
$consulta->execute([$nombre, $usuarioId]);
if ($consulta->fetchColumn()) {
    responder(false, 'El nombre de usuario ya está en uso.', 409);
}

$consulta = $pdo->prepare('SELECT foto FROM usuarios WHERE id = ?');
$consulta->execute([$usuarioId]);
$fotoAnterior = $consulta->fetchColumn();

// Solo se cambian la contraseña y la foto si se enviaron.
$campos = ['nombre_de_usuario = ?'];
$valores = [$nombre];
if ($clave !== '') {
    $campos[] = 'password = ?';
    $valores[] = password_hash($clave, PASSWORD_DEFAULT);
}
$fotoNueva = null;
if (hayImagen('foto')) {
    $fotoNueva = guardarImagen('foto', 'usuarios');
    $campos[] = 'foto = ?';
    $valores[] = $fotoNueva;
}
$valores[] = $usuarioId;

try {
    $actualizacion = $pdo->prepare('UPDATE usuarios SET ' . implode(', ', $campos) . ' WHERE id = ?');
    $actualizacion->execute($valores);
} catch (PDOException $error) {
    borrarImagen($fotoNueva, 'usuarios');
    if ($error->getCode() === '23000') {
        responder(false, 'El nombre de usuario ya está en uso.', 409);
    }
    throw $error;
}

if ($fotoNueva) {
    borrarImagen($fotoAnterior, 'usuarios');
}

responder(true, 'Perfil actualizado correctamente');
