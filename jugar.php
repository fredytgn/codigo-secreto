<?php
require_once __DIR__ . '/funciones.php';

$codigo  = isset($_GET['codigo']) ? trim($_GET['codigo']) : '';
$jugador = isset($_GET['jugador']) ? strtoupper(trim($_GET['jugador'])) : '';

$errores = [];
$juegos = cargarJuegos();

if ($codigo === '' || !isset($juegos[$codigo])) {
    $errores[] = 'Partida no encontrada.';
} elseif (!in_array($jugador, ['A', 'B'], true)) {
    $errores[] = 'Jugador inválido.';
}

$partida = $errores ? null : $juegos[$codigo];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <!-- Auto-refresco cada 15 segundos para ver los intentos del rival -->
    <meta http-equiv="refresh" content="15">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>Jugar - Código Secreto</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="app-shell">
    <div class="card">
        <div class="card-header">
            <div>
                <div class="card-title">
                    <span class="card-title-dot"></span>
                    Jugar Código Secreto
                </div>
                <p class="card-subtitle">
                    Introduce intentos por turnos para adivinar el número secreto de tu rival.
                    Las bolas de colores te indicarán qué tan cerca estás.
                </p>
            </div>
            <div class="pill">
                <span class="pill-dot"></span>
                Actualización cada 15&nbsp;s
            </div>
        </div>

        <?php if (!empty($errores)): ?>
            <div class="alert alert-error">
                <strong>No se ha podido cargar la partida:</strong>
                <ul class="stack" style="margin: 0.3rem 0 0; padding-left: 1.1rem;">
                    <?php foreach ($errores as $e): ?>
                        <li><?php echo htmlspecialchars($e, ENT_QUOTES, 'UTF-8'); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div class="stack-row" style="margin-top: 0.75rem;">
                <a href="index.php" class="btn btn-secondary">Volver al inicio</a>
            </div>
            </div></div></body></html>
            <?php exit; ?>
        <?php endif; ?>

        <?php
        $longitud          = $partida['longitud'];
        $maxIntentos       = maxIntentos($longitud);
        $claveJugador      = $jugador === 'A' ? 'jugadorA' : 'jugadorB';
        $claveRival        = $jugador === 'A' ? 'jugadorB' : 'jugadorA';
        $misIntentos       = $partida[$claveJugador]['intentos'];
        $intentosRival     = $partida[$claveRival]['intentos'];
        $intentosUsados    = count($misIntentos);
        $intentosRestantes = $maxIntentos - $intentosUsados;
        $miSecreto         = $partida[$claveJugador]['secreto'];
        $nombreA           = $partida['jugadorA']['nombre'] ?? 'Jugador A';
        $nombreB           = $partida['jugadorB']['nombre'] ?? 'Jugador B';
        $nombreTurno       = $partida['turno'] === 'A' ? $nombreA : $nombreB;
        $miNombre          = $jugador === 'A' ? $nombreA : $nombreB;
        ?>

        <!-- 1. Zona principal: turno actual y envío de intento -->
        <section class="section">
            <?php if ($partida['terminada']): ?>
                <div class="alert <?php echo $partida['ganador'] === $jugador ? 'alert-info' : ($partida['ganador'] === null ? 'alert-info' : 'alert-error'); ?>">
                    <?php if ($partida['ganador'] === null): ?>
                        <span class="badge badge-neutral">Empate</span>
                        <p style="margin: 0.3rem 0 0;">La partida ha terminado en empate.</p>
                    <?php elseif ($partida['ganador'] === $jugador): ?>
                        <span class="badge badge-success">Victoria</span>
                        <p style="margin: 0.3rem 0 0;">¡Has ganado esta partida!</p>
                    <?php else: ?>
                        <span class="badge badge-danger">Derrota</span>
                        <p style="margin: 0.3rem 0 0;">Esta vez ha ganado tu rival.</p>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <div class="alert alert-info">
                    <div class="stack-row">
                        <span class="badge badge-neutral">Turno actual</span>
                        <strong><?php echo htmlspecialchars($nombreTurno, ENT_QUOTES, 'UTF-8'); ?></strong>
                    </div>
                    <p class="section-description" style="margin-top: 0.25rem;">
                        Si es tu turno y aún te quedan intentos, introduce un nuevo número
                        respetando la longitud indicada y sin repetir dígitos.
                    </p>
                </div>
            <?php endif; ?>

            <?php if (!$partida['terminada'] && $partida['turno'] === $jugador && $intentosRestantes > 0): ?>
                <form method="post" action="guardar_jugada.php" class="stack">
                    <input type="hidden" name="codigo" value="<?php echo htmlspecialchars($codigo, ENT_QUOTES, 'UTF-8'); ?>">
                    <input type="hidden" name="jugador" value="<?php echo htmlspecialchars($jugador, ENT_QUOTES, 'UTF-8'); ?>">
                    <div>
                        <label for="intento">
                            Tu intento (<?php echo (int)$longitud; ?> cifras, sin dígitos repetidos)
                        </label>
                        <input
                            id="intento"
                            type="text"
                            name="intento"
                            placeholder="Ej: 2719"
                            required
                            readonly
                        >
                    </div>
                    <div class="keypad" aria-hidden="true">
                        <?php for ($d = 1; $d <= 9; $d++): ?>
                            <button type="button" class="keypad-key" data-digit="<?php echo $d; ?>"><?php echo $d; ?></button>
                        <?php endfor; ?>
                        <button type="button" class="keypad-key" data-action="clear">Limpiar</button>
                        <button type="button" class="keypad-key" data-digit="0">0</button>
                        <button type="button" class="keypad-key" data-action="backspace">Borrar</button>
                    </div>
                    <button type="submit">Enviar intento</button>
                </form>
            <?php elseif (!$partida['terminada']): ?>
                <p class="section-description">
                    <em>No es tu turno o ya no te quedan intentos. Espera a que el rival juegue o reiniciad la partida.</em>
                </p>
            <?php endif; ?>
        </section>

        <!-- 2. Tus intentos (último arriba) -->
        <section class="section">
            <h2 class="section-title">Tus intentos</h2>
            <?php if (empty($misIntentos)): ?>
                <p class="section-description">Aún no has hecho intentos.</p>
            <?php else: ?>
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Intento</th>
                                <th>Pistas</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                        $totalIntentos = count($misIntentos);
                        for ($idx = $totalIntentos - 1; $idx >= 0; $idx--) :
                            $intento = $misIntentos[$idx];
                            $numeroIntento = htmlspecialchars($intento['numero'], ENT_QUOTES, 'UTF-8');
                            $verdes = (int)$intento['resultado']['verdes'];
                            $rojos  = (int)$intento['resultado']['rojos'];
                            $vacías = max(0, $longitud - ($verdes + $rojos));
                        ?>
                            <tr>
                                <td><?php echo (int)($totalIntentos - $idx); ?></td>
                                <td><?php echo $numeroIntento; ?></td>
                                <td>
                                    <span class="hint-dots" aria-hidden="true">
                                        <?php for ($v = 0; $v < $verdes; $v++): ?>
                                            <span class="hint-dot hint-dot--green"></span>
                                        <?php endfor; ?>
                                        <?php for ($r = 0; $r < $rojos; $r++): ?>
                                            <span class="hint-dot hint-dot--red"></span>
                                        <?php endfor; ?>
                                        <?php for ($e = 0; $e < $vacías; $e++): ?>
                                            <span class="hint-dot hint-dot--empty"></span>
                                        <?php endfor; ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endfor; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>

        <!-- 3. Intentos del rival -->
        <section class="section">
            <h2 class="section-title">Intentos del rival</h2>
            <?php if (empty($intentosRival)): ?>
                <p class="section-description">El rival aún no ha hecho intentos.</p>
            <?php else: ?>
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Intento</th>
                                <th>Pistas</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                        $totalIntentosR = count($intentosRival);
                        for ($idxR = $totalIntentosR - 1; $idxR >= 0; $idxR--) :
                            $intentoR = $intentosRival[$idxR];
                            $numeroIntentoR = htmlspecialchars($intentoR['numero'], ENT_QUOTES, 'UTF-8');
                            $verdesR = (int)$intentoR['resultado']['verdes'];
                            $rojosR  = (int)$intentoR['resultado']['rojos'];
                            $vacíasR = max(0, $longitud - ($verdesR + $rojosR));
                        ?>
                            <tr>
                                <td><?php echo (int)($totalIntentosR - $idxR); ?></td>
                                <td><?php echo $numeroIntentoR; ?></td>
                                <td>
                                    <span class="hint-dots" aria-hidden="true">
                                        <?php for ($v = 0; $v < $verdesR; $v++): ?>
                                            <span class="hint-dot hint-dot--green"></span>
                                        <?php endfor; ?>
                                        <?php for ($r = 0; $r < $rojosR; $r++): ?>
                                            <span class="hint-dot hint-dot--red"></span>
                                        <?php endfor; ?>
                                        <?php for ($e = 0; $e < $vacíasR; $e++): ?>
                                            <span class="hint-dot hint-dot--empty"></span>
                                        <?php endfor; ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endfor; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>

        <!-- 4. Leyenda de colores -->
        <section class="section">
            <h2 class="section-title">Leyenda de colores</h2>
            <p class="section-description">
                Cada intento se representa con un grupo de bolas, una por cifra del número:
                primero las verdes, luego las rojas y, por último, las sin relleno.
            </p>
            <div class="stack-row">
                <div class="stack-row">
                    <span class="hint-dot hint-dot--green"></span>
                    <span class="muted">Número y posición correctos</span>
                </div>
                <div class="stack-row">
                    <span class="hint-dot hint-dot--red"></span>
                    <span class="muted">Número correcto pero en otra posición</span>
                </div>
                <div class="stack-row">
                    <span class="hint-dot hint-dot--empty"></span>
                    <span class="muted">Ese número no está en el código del rival</span>
                </div>
            </div>
        </section>

        <!-- 5. Información de la partida -->
        <section class="section">
            <h2 class="section-title">Información de la partida</h2>
            <div class="stack">
                <div class="stack-row">
                    <span class="badge badge-neutral">Código</span>
                    <strong><?php echo htmlspecialchars($codigo, ENT_QUOTES, 'UTF-8'); ?></strong>
                </div>
                <div class="stack-row">
                    <span class="badge badge-neutral">Tú</span>
                    <span><?php echo htmlspecialchars($miNombre, ENT_QUOTES, 'UTF-8'); ?></span>
                </div>
                <div class="stack-row">
                    <span class="badge badge-neutral">Tu número</span>
                    <strong><?php echo htmlspecialchars($miSecreto, ENT_QUOTES, 'UTF-8'); ?></strong>
                </div>
                <div class="stack-row">
                    <span class="badge badge-neutral">Longitud</span>
                    <span><?php echo (int)$longitud; ?> cifras</span>
                </div>
                <div class="stack-row">
                    <span class="badge badge-neutral">Intentos</span>
                    <span>
                        <?php echo (int)$intentosUsados; ?> /
                        <?php echo (int)$maxIntentos; ?>
                        <span class="muted">(restantes: <?php echo (int)$intentosRestantes; ?>)</span>
                    </span>
                </div>
            </div>
        </section>

        <script>
            (function () {
                var input = document.getElementById('intento');
                if (!input) return;

                var maxLen = <?php echo (int)$longitud; ?>;

                function setValue(newVal) {
                    // No permitir más de maxLen ni dígitos repetidos
                    var limpio = '';
                    for (var i = 0; i < newVal.length && limpio.length < maxLen; i++) {
                        var ch = newVal.charAt(i);
                        if (ch < '0' || ch > '9') continue;
                        if (limpio.indexOf(ch) === -1) {
                            limpio += ch;
                        }
                    }
                    input.value = limpio;
                }

                function onKeyClick(e) {
                    var btn = e.target.closest('.keypad-key');
                    if (!btn) return;
                    var digit = btn.getAttribute('data-digit');
                    var action = btn.getAttribute('data-action');

                    if (digit !== null) {
                        if (input.value.length >= maxLen) return;
                        if (input.value.indexOf(digit) !== -1) return;
                        setValue(input.value + digit);
                    } else if (action === 'backspace') {
                        setValue(input.value.slice(0, -1));
                    } else if (action === 'clear') {
                        setValue('');
                    }
                }

                var keypad = document.querySelector('.keypad');
                if (keypad) {
                    keypad.addEventListener('click', onKeyClick);
                }
            })();
        </script>

        <div class="footer">
            <a href="index.php" class="btn btn-secondary">Volver al inicio</a>
            <span class="muted">La página se actualiza sola para mostrar los intentos del rival.</span>
        </div>
    </div>
</div>
</body>
</html>

