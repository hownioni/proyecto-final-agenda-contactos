<?php
// Utilidades comunes para responder JSON y leer la petición.

function responder($exito, $mensaje, $codigo = 200, $extra = [])
{
    http_response_code($codigo);
    echo json_encode(
        array_merge(['success' => $exito, 'message' => $mensaje], $extra),
        JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
    );
    exit;
}

function responderDatos($datos)
{
    echo json_encode(['success' => true, 'data' => $datos], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function exigirMetodo($metodo)
{
    if ($_SERVER['REQUEST_METHOD'] !== $metodo) {
        responder(false, 'Método no permitido.', 405);
    }
}

// Cuerpo JSON de la petición como arreglo (vacío si no es JSON válido).
function leerJson()
{
    $datos = json_decode(file_get_contents('php://input'), true);
    return is_array($datos) ? $datos : [];
}

// Texto recortado y escapado para guardar o devolver.
function limpiar($valor)
{
    return htmlspecialchars(trim((string) $valor), ENT_QUOTES, 'UTF-8');
}

// URL pública de la carpeta /api, p. ej. https://equipo.alwaysdata.net/api
function urlBaseApi()
{
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https');
    $esquema = $https ? 'https' : 'http';
    $ruta = dirname(dirname($_SERVER['SCRIPT_NAME']));
    return $esquema . '://' . $_SERVER['HTTP_HOST'] . rtrim(str_replace('\\', '/', $ruta), '/');
}
