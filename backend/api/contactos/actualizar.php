<?php
require_once __DIR__ . '/../config/cors.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/validacion.php';
require_once __DIR__ . '/../config/imagenes.php';

exigirMetodo('POST');
verificarTamanoPeticion();

$id = leerId($_POST['id'] ?? null);
if ($id === null) {
    responder(false, 'El id del contacto no es válido.', 422);
}

// El contacto debe existir y pertenecer al usuario del token.
$consulta = $pdo->prepare('SELECT foto FROM contactos WHERE id = ? AND usuario_id = ?');
$consulta->execute([$id, $usuarioId]);
$fotoAnterior = $consulta->fetchColumn();
if ($fotoAnterior === false) {
    responder(false, 'Contacto no encontrado.', 404);
}

$contacto = leerContacto();
$errores = validarContacto($contacto);
if (hayImagen('foto') && ($error = validarImagen('foto'))) {
    $errores[] = $error;
}
rechazarSiHayErrores($errores);

// Sin foto nueva se conserva la anterior.
$foto = hayImagen('foto') ? guardarImagen('foto', 'contactos') : $fotoAnterior;

try {
    $actualizacion = $pdo->prepare(
        'UPDATE contactos
         SET nombre = ?, apellido = ?, telefono = ?, email = ?, direccion = ?, notas = ?, foto = ?
         WHERE id = ? AND usuario_id = ?'
    );
    $actualizacion->execute([
        $contacto['nombre'], $contacto['apellido'], $contacto['telefono'], $contacto['email'],
        $contacto['direccion'], $contacto['notas'], $foto, $id, $usuarioId,
    ]);
} catch (Exception $error) {
    if ($foto !== $fotoAnterior) {
        borrarImagen($foto, 'contactos');
    }
    throw $error;
}

if ($foto !== $fotoAnterior) {
    borrarImagen($fotoAnterior, 'contactos');
}

responder(true, 'Contacto actualizado correctamente');
