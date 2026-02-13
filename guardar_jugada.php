<?php
require_once __DIR__ . '/funciones.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$codigo  = isset($_POST['codigo']) ? trim($_POST['codigo']) : '';
$jugador = isset($_POST['jugador']) ? strtoupper(trim($_POST['jugador'])) : '';
$intento = isset($_POST['intento']) ? trim($_POST['intento']) : '';

$juegos = cargarJuegos();

if ($codigo === '' || !isset($juegos[$codigo]) || !in_array($jugador, ['A', 'B'], true)) {
    header('Location: index.php');
    exit;
}

$partida = $juegos[$codigo];
$longitud = $partida['longitud'];
$maxIntentos = maxIntentos($longitud);

$claveJugador   = $jugador === 'A' ? 'jugadorA' : 'jugadorB';
$claveContrario = $jugador === 'A' ? 'jugadorB' : 'jugadorA';

// Si ya terminó, volver a la vista de juego
if ($partida['terminada']) {
    header('Location: jugar.php?codigo=' . urlencode($codigo) . '&jugador=' . urlencode($jugador));
    exit;
}

// Comprobar que sea su turno
if ($partida['turno'] !== $jugador) {
    header('Location: jugar.php?codigo=' . urlencode($codigo) . '&jugador=' . urlencode($jugador));
    exit;
}

// Comprobar que el rival ya tenga su secreto
if ($partida[$claveContrario]['secreto'] === null) {
    header('Location: jugar.php?codigo=' . urlencode($codigo) . '&jugador=' . urlencode($jugador));
    exit;
}

// Comprobar número válido
if (!numeroValido($intento, $longitud)) {
    header('Location: jugar.php?codigo=' . urlencode($codigo) . '&jugador=' . urlencode($jugador));
    exit;
}

// Comprobar intentos restantes del jugador
$intentosJugador = $partida[$claveJugador]['intentos'];
if (count($intentosJugador) >= $maxIntentos) {
    header('Location: jugar.php?codigo=' . urlencode($codigo) . '&jugador=' . urlencode($jugador));
    exit;
}

// Calcular resultado frente al secreto del contrario
$resultado = comprobarIntento($partida[$claveContrario]['secreto'], $intento);

// Añadir intento
$partida[$claveJugador]['intentos'][] = [
    'numero'   => $intento,
    'resultado'=> $resultado
];

// Revisar si ha ganado
$ganador = $partida['ganador'];
$terminada = $partida['terminada'];

if ($resultado['verdes'] === $longitud) {
    $ganador = $jugador;
    $terminada = true;
} else {
    // comprobar si ambos se quedaron sin intentos (empate posible)
    $intentosA = count($partida['jugadorA']['intentos']);
    $intentosB = count($partida['jugadorB']['intentos']);

    $sinA = ($intentosA >= maxIntentos($longitud));
    $sinB = ($intentosB >= maxIntentos($longitud));

    if ($sinA && $sinB && $ganador === null) {
        $terminada = true;
        $ganador = null; // empate
    }
}

// Actualizar estado
$partida['ganador']   = $ganador;
$partida['terminada'] = $terminada;

// Cambiar turno si no ha terminado
if (!$terminada) {
    $partida['turno'] = $jugador === 'A' ? 'B' : 'A';
}

$juegos[$codigo] = $partida;
guardarJuegos($juegos);

// Volver a la pantalla de juego
header('Location: jugar.php?codigo=' . urlencode($codigo) . '&jugador=' . urlencode($jugador));
exit;

