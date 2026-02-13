<?php
require_once __DIR__ . '/funciones.php';

$errores = [];
$codigoPartida = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $longitud = isset($_POST['longitud']) ? (int)$_POST['longitud'] : 4;
    $secreto  = isset($_POST['secreto']) ? trim($_POST['secreto']) : '';
    $nombreA  = isset($_POST['nombre_jugador']) ? trim($_POST['nombre_jugador']) : '';

    if (!in_array($longitud, [3, 4, 5], true)) {
        $errores[] = 'La longitud debe ser 3, 4 o 5.';
    }

    if ($nombreA === '') {
        $errores[] = 'Introduce un nombre para el Jugador A.';
    }

    if (!numeroValido($secreto, $longitud)) {
        $errores[] = 'Número secreto inválido. Debe ser numérico, de longitud correcta y sin dígitos repetidos.';
    }

    if (empty($errores)) {
        $juegos = cargarJuegos();
        do {
            $codigoPartida = generarCodigoPartida(6);
        } while (isset($juegos[$codigoPartida]));

        $juegos[$codigoPartida] = [
            'codigo_partida' => $codigoPartida,
            'longitud'       => $longitud,
            'jugadorA'       => [
                'nombre'   => $nombreA,
                'secreto'  => $secreto,
                'intentos' => []
            ],
            'jugadorB'       => [
                'nombre'   => null,
                'secreto'  => null,
                'intentos' => []
            ],
            'turno'    => 'A',
            'terminada'=> false,
            'ganador'  => null
        ];

        if (!guardarJuegos($juegos)) {
            $errores[] = 'No se pudo guardar la partida.';
            $codigoPartida = null;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>Crear partida - Código Secreto</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="app-shell">
    <div class="card">
        <div class="card-header">
            <div>
                <div class="card-title">
                    <span class="card-title-dot"></span>
                    Crear partida
                </div>
                <p class="card-subtitle">
                    Configura la partida como Jugador A: elige la longitud del número y define tu código secreto.
                </p>
            </div>
            <div class="pill">
                <span class="pill-dot"></span>
                Paso 1 de 3
            </div>
        </div>

        <?php if (!empty($errores)): ?>
            <div class="alert alert-error">
                <strong>Revisa los datos introducidos:</strong>
                <ul class="stack" style="margin: 0.3rem 0 0; padding-left: 1.1rem;">
                    <?php foreach ($errores as $e): ?>
                        <li><?php echo htmlspecialchars($e, ENT_QUOTES, 'UTF-8'); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php if ($codigoPartida === null): ?>
            <form method="post" class="section stack">
                <div>
                    <label for="nombre_jugador">Tu nombre (Jugador A)</label>
                    <input
                        id="nombre_jugador"
                        type="text"
                        name="nombre_jugador"
                        placeholder="Ej: Ana"
                        required
                    >
                </div>

                <div>
                    <label for="longitud">Longitud del número</label>
                    <select id="longitud" name="longitud">
                        <option value="3">3 cifras · 8 intentos</option>
                        <option value="4" selected>4 cifras · 10 intentos (recomendado)</option>
                        <option value="5">5 cifras · 15 intentos</option>
                    </select>
                </div>

                <div>
                    <label for="secreto">
                        Tu número secreto
                    </label>
                    <input
                        id="secreto"
                        type="text"
                        name="secreto"
                        placeholder="Ej: 2719"
                        required
                    >
                    <p class="section-description" style="margin-top: 0.25rem;">
                        Debe ser un número sin dígitos repetidos, de la longitud seleccionada
                        (por ejemplo, para 4 cifras, algo como 2719 o 8406).
                    </p>
                </div>

                <div class="stack-row">
                    <button type="submit">Crear partida</button>
                    <a href="index.php" class="btn btn-secondary">Volver al inicio</a>
                </div>
            </form>
        <?php else: ?>
            <section class="section stack">
                <h2 class="section-title">Partida creada</h2>
                <p class="section-description">
                    Comparte este código con tu rival. Ambos lo necesitaréis para entrar en la misma partida.
                </p>

                <div class="alert alert-info">
                    <div class="stack-row">
                        <span class="badge badge-neutral">Código de partida</span>
                        <strong style="font-size: 1.05rem;">
                            <?php echo htmlspecialchars($codigoPartida, ENT_QUOTES, 'UTF-8'); ?>
                        </strong>
                    </div>
                </div>

                <p>
                    Cuando tu rival tenga el código, puede entrar desde la pantalla de inicio
                    como Jugador B.
                </p>

                <div class="stack-row">
                    <a href="jugar.php?codigo=<?php echo urlencode($codigoPartida); ?>&jugador=A" class="btn">
                        Ir al juego como Jugador A
                    </a>
                    <a href="index.php" class="btn btn-secondary">Volver al inicio</a>
                </div>
            </section>
        <?php endif; ?>

        <div class="footer">
            <span>Tu número secreto nunca se mostrará al rival.</span>
            <span class="muted">Ambos intentaréis adivinar el número del otro por turnos.</span>
        </div>
    </div>
</div>
</body>
</html>

