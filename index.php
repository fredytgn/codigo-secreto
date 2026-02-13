<?php
// index.php
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>Código Secreto - Inicio</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="app-shell">
        <div class="card">
            <div class="card-header">
                <div>
                    <div class="card-title">
                        <span class="card-title-dot"></span>
                        Código Secreto
                    </div>
                    <p class="card-subtitle">
                        Juego para dos personas: crea una partida, comparte el código y compite por adivinar antes el número secreto.
                    </p>
                </div>
                <div class="pill">
                    <span class="pill-dot"></span>
                    2 jugadores · online local
                </div>
            </div>

            <div class="layout-two-columns">
                <section class="section">
                    <h2 class="section-title">1 · Crear partida 2 jugadores</h2>
                    <p class="section-description">
                        El jugador A crea la partida, define su número secreto y obtiene un código
                        para compartir con el jugador B.
                    </p>
                    <ul class="link-list">
                        <li class="link-item">
                            <a href="crear_partida.php" class="link-chip">
                                <strong>Crear nueva partida</strong>
                                <span>Modo 2 jugadores</span>
                            </a>
                        </li>
                    </ul>
                </section>

                <section class="section">
                    <h2 class="section-title">2 · Unirse a partida</h2>
                    <p class="section-description">
                        El jugador B introduce el código que le ha compartido el jugador A y define
                        su propio número secreto.
                    </p>
                    <form method="get" action="unirse_partida.php" class="stack">
                        <div>
                            <label for="codigo">Código de partida</label>
                            <input id="codigo" type="text" name="codigo" placeholder="Ej: A7F3K9" required>
                        </div>
                        <button type="submit">
                            Unirse a la partida
                        </button>
                    </form>
                </section>
            </div>

            <section class="section">
                <h2 class="section-title">3 · Jugar en solitario</h2>
                <p class="section-description">
                    El sistema genera automáticamente un número secreto y tú intentas adivinarlo
                    antes de agotar los intentos disponibles.
                </p>
                <ul class="link-list">
                    <li class="link-item">
                        <a href="jugar_solo.php" class="link-chip">
                            <strong>Empezar partida en solitario</strong>
                            <span>1 jugador</span>
                        </a>
                    </li>
                </ul>
            </section>

            <div class="footer">
                <span>Consejo: en modo 2 jugadores, acordad estar en la misma sala o en llamada para comentar la partida.</span>
                <span class="muted">En modo solitario, solo tú ves el número y tus intentos.</span>
            </div>
        </div>
    </div>
</body>
</html>

