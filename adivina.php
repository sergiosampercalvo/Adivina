<?php
// Juego simple: Adivina el número (1–10)

// Genera un número aleatorio y lo guarda en un campo oculto
$numero_secreto = isset($_POST['numero_secreto']) ? (int)$_POST['numero_secreto'] : rand(1, 10);
$intentos = isset($_POST['intentos']) ? (int)$_POST['intentos'] : 3;
$mensaje = "";

// Procesa la respuesta del jugador
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['intento'])) {
    $intento = (int)$_POST['intento'];

    if ($intento == $numero_secreto) {
        $mensaje = "Correcto! El número era $numero_secreto.";
        $juego_terminado = true;
    } else {
        $intentos--;
        if ($intentos > 0) {
            if ($intento < $numero_secreto) {
                $mensaje = "El número secreto es mayor que $intento. Te quedan $intentos intentos.";
            } else {
                $mensaje = "El número secreto es menor que $intento. Te quedan $intentos intentos.";
            }
        } else {
            $mensaje = "Has perdido. El número era $numero_secreto.";
            $juego_terminado = true;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Adivina el número</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <h1>Adivina el número (1 al 10)</h1>

    <p><?= $mensaje ?></p>

    <?php if (empty($juego_terminado)): ?>
        <form method="post">
            <input type="hidden" name="numero_secreto" value="<?= $numero_secreto ?>">
            <input type="hidden" name="intentos" value="<?= $intentos ?>">
            <label for="intento">Introduce un número:</label>
            <input type="number" name="intento" min="1" max="10" required>
            <button type="submit">Probar suerte</button>
        </form>
    <?php else: ?>
        <form method="post">
            <button type="submit">Jugar de nuevo</button>
        </form>
    <?php endif; ?>
</body>
</html>