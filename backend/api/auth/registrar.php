<?php
require_once __DIR__ . '/../config/cors.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/validacion.php';
require_once __DIR__ . '/../config/imagenes.php';

exigirMetodo('POST');
verificarTamanoPeticion();

$nombre = limpiar($_POST['nombre_de_usuario'] ?? '');
$clave = (string) ($_POST['password'] ?? '');

$errores = validarUsuario($nombre, $clave);
if (hayImagen('foto') && ($error = validarImagen('foto'))) {
    $errores[] = $error;
}
rechazarSiHayErrores($errores);

$consulta = $pdo->prepare('SELECT 1 FROM usuarios WHERE nombre_de_usuario = ?');
$consulta->execute([$nombre]);
if ($consulta->fetchColumn()) {
    responder(false, 'El nombre de usuario ya está en uso.', 409);
}

$foto = hayImagen('foto') ? guardarImagen('foto', 'usuarios') : null;

try {
    $insercion = $pdo->prepare('INSERT INTO usuarios (nombre_de_usuario, password, foto) VALUES (?, ?, ?)');
    $insercion->execute([$nombre, password_hash($clave, PASSWORD_DEFAULT), $foto]);
} catch (PDOException $error) {
    borrarImagen($foto, 'usuarios');
    if ($error->getCode() === '23000') {
        responder(false, 'El nombre de usuario ya está en uso.', 409);
    }
    throw $error;
}

responder(true, 'Usuario registrado correctamente', 201);
