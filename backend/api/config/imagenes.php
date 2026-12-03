<?php
// Subida y borrado de imágenes (JPG, PNG, WEBP) en /api/uploads/<carpeta>/.

const IMAGEN_TAMANO_MAXIMO = 5242880; // 5 MB
const IMAGEN_TIPOS = [
    IMAGETYPE_JPEG => 'jpg',
    IMAGETYPE_PNG => 'png',
    IMAGETYPE_WEBP => 'webp',
];

// Si el cuerpo supera post_max_size, PHP descarta $_POST y $_FILES sin avisar.
function verificarTamanoPeticion()
{
    if (empty($_POST) && empty($_FILES) && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
        responder(false, 'La petición es demasiado grande. La imagen no debe superar 5 MB.', 413);
    }
}

// ¿Se envió un archivo en el campo? (un campo vacío del formulario no cuenta)
function hayImagen($campo)
{
    return isset($_FILES[$campo]) && $_FILES[$campo]['error'] !== UPLOAD_ERR_NO_FILE;
}

// Valida la imagen del campo y devuelve el mensaje de error, o null si es válida.
function validarImagen($campo)
{
    $archivo = $_FILES[$campo];
    if (is_array($archivo['error'])) {
        return 'Envía una sola imagen.';
    }
    if ($archivo['error'] === UPLOAD_ERR_INI_SIZE || $archivo['error'] === UPLOAD_ERR_FORM_SIZE
        || $archivo['size'] > IMAGEN_TAMANO_MAXIMO) {
        return 'La imagen no debe superar 5 MB.';
    }
    if ($archivo['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($archivo['tmp_name'])) {
        return 'No se pudo recibir la imagen.';
    }
    // El tipo se comprueba por el contenido real del archivo, no por su nombre.
    $info = @getimagesize($archivo['tmp_name']);
    if ($info === false || !isset(IMAGEN_TIPOS[$info[2]])) {
        return 'La imagen debe ser JPG, PNG o WEBP.';
    }
    return null;
}

// Guarda la imagen ya validada con un nombre aleatorio y devuelve su URL pública.
function guardarImagen($campo, $carpeta)
{
    $archivo = $_FILES[$campo];
    $info = getimagesize($archivo['tmp_name']);
    $nombre = bin2hex(random_bytes(16)) . '.' . IMAGEN_TIPOS[$info[2]];
    $destino = __DIR__ . '/../uploads/' . $carpeta . '/' . $nombre;

    if (!move_uploaded_file($archivo['tmp_name'], $destino)) {
        throw new RuntimeException('No se pudo mover la imagen a ' . $destino);
    }
    return urlBaseApi() . '/uploads/' . $carpeta . '/' . $nombre;
}

// Borra el archivo al que apunta una URL guardada por guardarImagen().
function borrarImagen($url, $carpeta)
{
    if (!$url) {
        return;
    }
    $nombre = basename(parse_url($url, PHP_URL_PATH));
    if (!preg_match('/^[a-f0-9]{32}\.(jpg|png|webp)$/', $nombre)) {
        return;
    }
    $ruta = __DIR__ . '/../uploads/' . $carpeta . '/' . $nombre;
    if (is_file($ruta)) {
        unlink($ruta);
    }
}
