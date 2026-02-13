<?php
// funciones.php

const RUTA_JUEGOS = __DIR__ . '/games.json';

/**
 * Carga el listado completo de partidas desde el archivo JSON.
 */
function cargarJuegos(): array {
    if (!file_exists(RUTA_JUEGOS)) {
        return [];
    }
    $contenido = file_get_contents(RUTA_JUEGOS);
    if ($contenido === false || trim($contenido) === '') {
        return [];
    }
    $datos = json_decode($contenido, true);
    return is_array($datos) ? $datos : [];
}

/**
 * Guarda el listado de partidas en el archivo JSON.
 */
function guardarJuegos(array $juegos): bool {
    $json = json_encode($juegos, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    return file_put_contents(RUTA_JUEGOS, $json) !== false;
}

/**
 * Genera un código de partida aleatorio.
 */
function generarCodigoPartida(int $longitud = 6): string {
    $caracteres = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
    $codigo = '';
    $len = strlen($caracteres);
    for ($i = 0; $i < $longitud; $i++) {
        $codigo .= $caracteres[random_int(0, $len - 1)];
    }
    return $codigo;
}

/**
 * Devuelve el máximo de intentos según la longitud del número.
 */
function maxIntentos(int $longitud): int {
    switch ($longitud) {
        case 3: return 8;
        case 4: return 10;
        case 5: return 15;
        default: return 10;
    }
}

/**
 * Comprueba si un número es válido: longitud correcta, solo dígitos y sin repetidos.
 */
function numeroValido(string $numero, int $longitud): bool {
    if (strlen($numero) !== $longitud) return false;
    if (!ctype_digit($numero)) return false;

    $digitos = str_split($numero);
    return count($digitos) === count(array_unique($digitos));
}

/**
 * Compara un intento contra un número secreto y devuelve verdes/rojos.
 */
function comprobarIntento(string $secreto, string $intento): array {
    $verdes = 0;
    $rojos = 0;
    $len = strlen($secreto);

    for ($i = 0; $i < $len; $i++) {
        if ($intento[$i] === $secreto[$i]) {
            $verdes++;
        } elseif (strpos($secreto, $intento[$i]) !== false) {
            $rojos++;
        }
    }

    return ['verdes' => $verdes, 'rojos' => $rojos];
}

/**
 * Genera un número secreto aleatorio con dígitos no repetidos.
 */
function generarNumeroSecreto(int $longitud): string {
    $digitos = range(0, 9);
    shuffle($digitos);
    $seleccionados = array_slice($digitos, 0, max(1, $longitud));
    return implode('', $seleccionados);
}
