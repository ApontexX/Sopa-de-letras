<?php
session_start();

if (!isset($_POST['seleccion']) || !isset($_POST['letras'])) {
    die("Datos incompletos.");
}

$seleccion = json_decode($_POST['seleccion'], true);
$letras = $_POST['letras'];
$palabraCorrecta = isset($_SESSION['palabra']) ? $_SESSION['palabra'] : '';
$nombre = isset($_SESSION['nombre']) ? $_SESSION['nombre'] : 'Invitado';
$tamano = isset($_SESSION['tamano']) ? $_SESSION['tamano'] : 0;
$inicio = isset($_SESSION['inicio']) ? $_SESSION['inicio'] : time();

$palabraFormada = '';
foreach ($seleccion as $coord) {
    $fila = intval($coord[0]);
    $col = intval($coord[1]);
    if (isset($letras[$fila][$col])) {
        $palabraFormada .= $letras[$fila][$col];
    } else {
        die("Coordenadas inválidas.");
    }
}

$tiempo = time() - $inicio;
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultado</title>
    <!-- Vincula Bootstrap (opcional) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Tu CSS personalizado -->
    <link rel="stylesheet" href="style.css">
</head>
<body class="container mt-4">
 <div class="row">
     <div class="col-12 text-center">
<?php
if ($palabraFormada === $palabraCorrecta) {
    echo "<h2 class='text-success'>✅ ¡Felicidades, $nombre! Encontraste la palabra <b>$palabraCorrecta</b> en $tiempo segundos.</h2>
    <form method='POST' action='guardar.php'>
        <input type='hidden' name='nombre' value='" . htmlspecialchars($nombre) . "'>
        <input type='hidden' name='palabra' value='" . htmlspecialchars($palabraCorrecta) . "'>
        <input type='hidden' name='tamano' value='" . intval($tamano) . "'>
        <input type='hidden' name='tiempo' value='" . intval($tiempo) . "'>
        <button type='submit' class='btn btn-primary mt-2'>Guardar récord</button>
    </form>
    <br><a href='index.php' class='btn btn-secondary mt-2'>Volver al inicio</a>";
} else {
    echo "<h2 class='text-danger'>❌ Lo siento, $nombre. Seleccionaste <b>$palabraFormada</b>, pero la palabra correcta era <b>$palabraCorrecta</b>.</h2>";
    echo "<a href='index.php' class='btn btn-secondary mt-2'>Volver al inicio</a>";
}
?>
     </div>
 </div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
