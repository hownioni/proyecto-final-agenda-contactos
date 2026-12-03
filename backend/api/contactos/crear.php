<?php
require_once __DIR__ . '/../config/cors.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/validacion.php';
require_once __DIR__ . '/../config/imagenes.php';

exigirMetodo('POST');
verificarTamanoPeticion();

$contacto = leerContacto();
$errores = validarContacto($contacto);
if (!hayImagen('foto')) {
    $errores[] = 'La foto es obligatoria.';
} elseif ($error = validarImagen('foto')) {
    $errores[] = $error;
}
rechazarSiHayErrores($errores);

$foto = guardarImagen('foto', 'contactos');

try {
    $insercion = $pdo->prepare(
        'INSERT INTO contactos (usuario_id, nombre, apellido, telefono, email, direccion, notas, foto)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
    );
    $insercion->execute([
        $usuarioId, $contacto['nombre'], $contacto['apellido'], $contacto['telefono'],
        $contacto['email'], $contacto['direccion'], $contacto['notas'], $foto,
    ]);
} catch (Exception $error) {
    borrarImagen($foto, 'contactos');
    throw $error;
}

responder(true, 'Contacto creado correctamente', 201, ['id' => (int) $pdo->lastInsertId()]);
