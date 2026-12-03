<?php
// Valida el token Bearer de la petición y define $usuarioId.
// Requiere que database.php ya esté incluido ($pdo).

function obtenerTokenBearer()
{
    $encabezado = '';
    if (!empty($_SERVER['HTTP_AUTHORIZATION'])) {
        $encabezado = $_SERVER['HTTP_AUTHORIZATION'];
    } elseif (!empty($_SERVER['REDIRECT_HTTP_AUTHORIZATION'])) {
        $encabezado = $_SERVER['REDIRECT_HTTP_AUTHORIZATION'];
    } elseif (function_exists('getallheaders')) {
        foreach (getallheaders() as $nombre => $valor) {
            if (strtolower($nombre) === 'authorization') {
                $encabezado = $valor;
            }
        }
    }

    if (preg_match('/^Bearer\s+([a-f0-9]{64})$/i', trim($encabezado), $coincidencia)) {
        return strtolower($coincidencia[1]);
    }
    return '';
}

$token = obtenerTokenBearer();
if ($token === '') {
    responder(false, 'Token no proporcionado o con formato inválido.', 401);
}

$consulta = $pdo->prepare('SELECT id FROM usuarios WHERE token = ? AND token_expiracion > NOW()');
$consulta->execute([$token]);
$usuarioId = $consulta->fetchColumn();

if ($usuarioId === false) {
    responder(false, 'Token inválido o expirado.', 401);
}
$usuarioId = (int) $usuarioId;
