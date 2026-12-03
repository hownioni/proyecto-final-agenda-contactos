<?php
require_once __DIR__ . '/../config/cors.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/validacion.php';
require_once __DIR__ . '/../config/imagenes.php';

exigirMetodo('POST');

// El contrato manda JSON; se acepta también un campo de formulario.
$datos = leerJson() ?: $_POST;
$id = leerId($datos['id'] ?? null);
if ($id === null) {
    responder(false, 'El id del contacto no es válido.', 422);
}

$consulta = $pdo->prepare('SELECT foto FROM contactos WHERE id = ? AND usuario_id = ?');
$consulta->execute([$id, $usuarioId]);
$foto = $consulta->fetchColumn();
if ($foto === false) {
    responder(false, 'Contacto no encontrado.', 404);
}

$eliminacion = $pdo->prepare('DELETE FROM contactos WHERE id = ? AND usuario_id = ?');
$eliminacion->execute([$id, $usuarioId]);
borrarImagen($foto, 'contactos');

responder(true, 'Contacto eliminado correctamente');
