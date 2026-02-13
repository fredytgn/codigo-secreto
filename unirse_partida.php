<?php
require_once __DIR__ . '/funciones.php';

$errores = [];
$codigo = isset($_GET['codigo']) ? trim($_GET['codigo']) : '';
$partida = null;
$longitud = null;

if ($codigo !== '') {
    $juegos = cargarJuegos();
    if (isset($juegos[$codigo])) {
        $partida = $juegos[$codigo];
        $longitud = $partida['longitud'];
    } else {
        $errores[] = 'No existe una partida con ese código.';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $codigo = isset($_POST['codigo']) ? trim($_POST['codigo']) : '';
    $secreto = isset($_POST['secreto']) ? trim($_POST['secreto']) : '';
    $nombreB = isset($_POST['nombre_jugador']) ? trim($_POST['nombre_jugador']) : '';
    $juegos = cargarJuegos();

    if (!isset($juegos[$codigo])) {
        $errores[] = 'No existe una partida con ese código.';
    } else {
        $partida = $juegos[$codigo];
        $longitud = $partida['longitud'];

        if ($partida['jugadorB']['secreto'] !== null) {
            $errores[] = 'La partida ya tiene un jugador B.';
        }

        if ($nombreB === '') {
            $errores[] = 'Introduce un nombre para el Jugador B.';
        }

        if (!numeroValido($secreto, $longitud)) {
            $errores[] = 'Número secreto inválido. Debe ser numérico, de longitud correcta y sin dígitos repetidos.';
        }

        if (empty($errores)) {
            $juegos[$codigo]['jugadorB']['nombre'] = $nombreB;
            $juegos[$codigo]['jugadorB']['secreto'] = $secreto;
            if (guardarJuegos($juegos)) {
                header('Location: jugar.php?codigo=' . urlencode($codigo) . '&jugador=B');
                exit;
            } else {
                $errores[] = 'No se pudo guardar la partida.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>Unirse a partida - Código Secreto</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="app-shell">
    <div class="card">
        <div class="card-header">
            <div>
                <div class="card-title">
                    <span class="card-title-dot"></span>
                    Unirse a partida
                </div>
                <p class="card-subtitle">
                    Entra como Jugador B usando el código que te ha compartido el Jugador A
                    y define tu propio número secreto.
                </p>
            </div>
            <div class="pill">
                <span class="pill-dot"></span>
                Paso 2 de 3
            </div>
        </div>

        <?php if (!empty($errores)): ?>
            <div class="alert alert-error">
                <strong>No hemos podido continuar:</strong>
                <ul class="stack" style="margin: 0.3rem 0 0; padding-left: 1.1rem;">
                    <?php foreach ($errores as $e): ?>
                        <li><?php echo htmlspecialchars($e, ENT_QUOTES, 'UTF-8'); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php if ($partida === null || $partida['jugadorB']['secreto'] !== null): ?>
            <section class="section stack">
                <h2 class="section-title">Buscar partida</h2>
                <p class="section-description">
                    Introduce el código que aparece en la pantalla del Jugador A. Si no tienes
                    código, pídeselo o cread juntos una nueva partida.
                </p>
                <form method="get" class="stack">
                    <div>
                        <label for="codigo">Código de partida</label>
                        <input
                            id="codigo"
                            type="text"
                            name="codigo"
                            value="<?php echo htmlspecialchars($codigo, ENT_QUOTES, 'UTF-8'); ?>"
                            placeholder="Ej: A7F3K9"
                            required
                        >
                    </div>
                    <div class="stack-row">
                        <button type="submit">Buscar partida</button>
                        <a href="index.php" class="btn btn-secondary">Volver al inicio</a>
                    </div>
                </form>
            </section>
        <?php else: ?>
            <section class="section stack">
                <h2 class="section-title">Partida encontrada</h2>
                <p class="section-description">
                    Se ha encontrado una partida con ese código. Solo falta que definas tu número secreto
                    para comenzar a jugar.
                </p>

                <div class="alert alert-info">
                    <div class="stack-row">
                        <span class="badge badge-neutral">Longitud del número</span>
                        <strong><?php echo (int)$longitud; ?> cifras</strong>
                    </div>
                </div>

                <form method="post" class="stack">
                    <input type="hidden" name="codigo" value="<?php echo htmlspecialchars($codigo, ENT_QUOTES, 'UTF-8'); ?>">
                    <div>
                        <label for="nombre_jugador">Tu nombre (Jugador B)</label>
                        <input
                            id="nombre_jugador"
                            type="text"
                            name="nombre_jugador"
                            placeholder="Ej: Bruno"
                            required
                        >
                    </div>
                    <div>
                        <label for="secreto">Tu número secreto (sin dígitos repetidos)</label>
                        <input
                            id="secreto"
                            type="text"
                            name="secreto"
                            placeholder="Respeta la longitud indicada"
                            required
                        >
                    </div>
                    <div class="stack-row">
                        <button type="submit">Unirse a la partida</button>
                        <a href="index.php" class="btn btn-secondary">Cancelar</a>
                    </div>
                </form>
            </section>
        <?php endif; ?>

        <div class="footer">
            <span>Ni tu número secreto ni el de tu rival se muestran en pantalla.</span>
            <span class="muted">El objetivo es adivinar el número del otro antes de que se agoten los intentos.</span>
        </div>
    </div>
</div>
</body>
</html>

