<?php
// Validación de los datos de usuarios y contactos.

function longitud($texto)
{
    return function_exists('mb_strlen') ? mb_strlen($texto, 'UTF-8') : strlen($texto);
}

// Valida nombre de usuario y contraseña. Con $claveOpcional, la contraseña vacía
// se acepta (significa "no cambiarla"). Devuelve los errores encontrados.
function validarUsuario($nombre, $clave, $claveOpcional = false)
{
    $errores = [];
    if ($nombre === '') {
        $errores[] = 'El nombre de usuario es obligatorio.';
    } elseif (longitud($nombre) < 3 || longitud($nombre) > 50) {
        $errores[] = 'El nombre de usuario debe tener entre 3 y 50 caracteres.';
    }
    if ($clave === '') {
        if (!$claveOpcional) {
            $errores[] = 'La contraseña es obligatoria.';
        }
    } elseif (longitud($clave) < 6 || longitud($clave) > 72) {
        $errores[] = 'La contraseña debe tener entre 6 y 72 caracteres.';
    }
    return $errores;
}

// Lee los campos del contacto desde $_POST ya saneados. Los opcionales vacíos
// quedan en null.
function leerContacto()
{
    $contacto = [];
    foreach (['nombre', 'apellido', 'telefono', 'email', 'direccion', 'notas'] as $campo) {
        $valor = limpiar($_POST[$campo] ?? '');
        $contacto[$campo] = $valor === '' ? null : $valor;
    }
    return $contacto;
}

function validarContacto($contacto)
{
    $errores = [];
    $maximos = ['nombre' => 100, 'apellido' => 100, 'telefono' => 20, 'email' => 120, 'direccion' => 255, 'notas' => 5000];

    if ($contacto['nombre'] === null) {
        $errores[] = 'El nombre es obligatorio.';
    }
    if ($contacto['telefono'] === null) {
        $errores[] = 'El teléfono es obligatorio.';
    } elseif (!preg_match('/^\+?[0-9\s\-().]{7,20}$/', $contacto['telefono'])) {
        $errores[] = 'El teléfono solo puede tener dígitos, espacios, guiones, paréntesis y un + inicial (7 a 20 caracteres).';
    }
    if ($contacto['email'] !== null && !filter_var($contacto['email'], FILTER_VALIDATE_EMAIL)) {
        $errores[] = 'El correo electrónico no es válido.';
    }
    foreach ($maximos as $campo => $maximo) {
        if ($contacto[$campo] !== null && longitud($contacto[$campo]) > $maximo) {
            $errores[] = 'El campo ' . $campo . ' no debe superar ' . $maximo . ' caracteres.';
        }
    }
    return $errores;
}

// Responde con el primer error si hay alguno.
function rechazarSiHayErrores($errores)
{
    if ($errores) {
        responder(false, $errores[0], 422);
    }
}

// id entero positivo, o null.
function leerId($valor)
{
    $id = filter_var($valor, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    return $id === false ? null : $id;
}

// Contacto de la BD con los tipos y claves del contrato.
function formatearContacto($fila)
{
    return [
        'id' => (int) $fila['id'],
        'nombre' => $fila['nombre'],
        'apellido' => $fila['apellido'] ?? '',
        'telefono' => $fila['telefono'],
        'email' => $fila['email'] ?? '',
        'direccion' => $fila['direccion'] ?? '',
        'notas' => $fila['notas'] ?? '',
        'foto' => $fila['foto'] ?? '',
    ];
}
