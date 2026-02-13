<?php
session_start();
require_once __DIR__ . '/funciones.php';

if (!isset($_SESSION['solo_juego'])) {
    iniciarJuegoSolo(4);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['accion']) && $_POST['accion'] === 'nueva') {
        $longitudNueva = isset($_POST['longitud']) ? (int)$_POST['longitud'] : 4;
        if (!in_array($longitudNueva, [3, 4, 5], true)) {
            $longitudNueva = 4;
        }
        iniciarJuegoSolo($longitudNueva);
        header('Location: jugar_solo.php');
        exit;
    }

    $juego = $_SESSION['solo_juego'];
    $longitud = $juego['longitud'];
    $maxIntentos = maxIntentos($longitud);

    if (!$juego['terminada']) {
        $intento = isset($_POST['intento']) ? trim($_POST['intento']) : '';
        if (numeroValido($intento, $longitud)) {
            $intentos = $juego['intentos'];
            if (count($intentos) < $maxIntentos) {
                $resultado = comprobarIntento($juego['secreto'], $intento);
                $juego['intentos'][] = [
                    'numero'    => $intento,
                    'resultado' => $resultado,
                ];

                if ($resultado['verdes'] === $longitud) {
                    $juego['terminada'] = true;
                    $juego['ganador'] = true;
                } elseif (count($juego['intentos']) >= $maxIntentos) {
                    $juego['terminada'] = true;
                    $juego['ganador'] = false;
                }
            }
        }
    }

    $_SESSION['solo_juego'] = $juego;
    header('Location: jugar_solo.php');
    exit;
}

$juego = $_SESSION['solo_juego'];
$longitud    = $juego['longitud'];
$secreto     = $juego['secreto'];
$intentos    = $juego['intentos'];
$terminada   = $juego['terminada'];
$haGanado    = $juego['ganador'];
$maxIntentos = maxIntentos($longitud);
$intentosUsados = count($intentos);
$intentosRestantes = $maxIntentos - $intentosUsados;

function iniciarJuegoSolo(int $longitud): void {
    $_SESSION['solo_juego'] = [
        'longitud'  => $longitud,
        'secreto'   => generarNumeroSecreto($longitud),
        'intentos'  => [],
        'terminada' => false,
        'ganador'   => false,
    ];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>Modo solitario - Código Secreto</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="app-shell">
    <div class="card">
        <div class="card-header">
            <div>
                <div class="card-title">
                    <span class="card-title-dot"></span>
                    Modo solitario
                </div>
                <p class="card-subtitle">
                    Adivina el número secreto generado automáticamente antes de agotar tus intentos.
                </p>
            </div>
            <div class="pill">
                <span class="pill-dot"></span>
                Solo 1 jugador
            </div>
        </div>

        <section class="section">
            <?php if ($terminada): ?>
                <div class="alert <?php echo $haGanado ? 'alert-info' : 'alert-error'; ?>">
                    <?php if ($haGanado): ?>
                        <span class="badge badge-success">Victoria</span>
                        <p style="margin: 0.3rem 0 0;">¡Has descubierto el número secreto!</p>
                    <?php else: ?>
                        <span class="badge badge-danger">Fin de intentos</span>
                        <p style="margin: 0.3rem 0 0;">
                            Se han agotado los intentos. El número era
                            <strong><?php echo htmlspecialchars($secreto, ENT_QUOTES, 'UTF-8'); ?></strong>.
                        </p>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <div class="alert alert-info">
                    <p class="section-description" style="margin: 0;">
                        El sistema ha generado un número de <strong><?php echo (int)$longitud; ?></strong> cifras,
                        sin dígitos repetidos. Intenta adivinarlo antes de que se terminen los intentos.
                    </p>
                </div>
            <?php endif; ?>

            <?php if (!$terminada): ?>
                <form method="post" class="stack">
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
            <?php else: ?>
                <p class="section-description">
                    Puedes empezar una nueva partida con la dificultad que prefieras.
                </p>
            <?php endif; ?>
        </section>

        <section class="section">
            <h2 class="section-title">Tus intentos</h2>
            <p class="section-description">
                Intentos usados: <strong><?php echo (int)$intentosUsados; ?> / <?php echo (int)$maxIntentos; ?></strong>
                <span class="muted">(restantes: <?php echo (int)$intentosRestantes; ?>)</span>
            </p>
            <?php if (empty($intentos)): ?>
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
                        $totalIntentos = count($intentos);
                        for ($idx = $totalIntentos - 1; $idx >= 0; $idx--) :
                            $intento = $intentos[$idx];
                            $numeroIntento = htmlspecialchars($intento['numero'], ENT_QUOTES, 'UTF-8');
                            $verdes = (int)$intento['resultado']['verdes'];
                            $rojos  = (int)$intento['resultado']['rojos'];
                            $vacias = max(0, $longitud - ($verdes + $rojos));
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
                                        <?php for ($e = 0; $e < $vacias; $e++): ?>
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

        <section class="section">
            <h2 class="section-title">Leyenda de colores</h2>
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
                    <span class="muted">Ese número no está en el código secreto</span>
                </div>
            </div>
        </section>

        <section class="section">
            <h2 class="section-title">Nueva partida</h2>
            <form method="post" class="stack-row">
                <input type="hidden" name="accion" value="nueva">
                <label for="longitud">
                    Longitud del número
                </label>
                <select id="longitud" name="longitud">
                    <option value="3" <?php echo $longitud === 3 ? 'selected' : ''; ?>>3 cifras · 8 intentos</option>
                    <option value="4" <?php echo $longitud === 4 ? 'selected' : ''; ?>>4 cifras · 10 intentos</option>
                    <option value="5" <?php echo $longitud === 5 ? 'selected' : ''; ?>>5 cifras · 15 intentos</option>
                </select>
                <button type="submit" class="btn">Empezar nueva partida</button>
            </form>
        </section>

        <script>
            (function () {
                var input = document.getElementById('intento');
                if (!input) return;

                var maxLen = <?php echo (int)$longitud; ?>;

                function setValue(newVal) {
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
            <span class="muted">Tu número secreto lo decide el sistema y solo tú ves tus intentos.</span>
        </div>
    </div>
</div>
</body>
</html>

