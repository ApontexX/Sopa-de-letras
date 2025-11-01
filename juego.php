<?php
session_start();
require 'db.php'; // Conexión a MySQL


if (!isset($_GET['tamano']) || !isset($_GET['nombre'])) {
    header("Location: index.php");
    exit();
}

$nombre = $_GET['nombre'];
$tamano = intval($_GET['tamano']);

// Conectar a la base de datos
$conexion = new mysqli("localhost", "root", "", "sopa");
if ($conexion->connect_error) {
    die("Conexión fallida: " . $conexion->connect_error);
}

// Consultar palabras con longitud menor o igual al tamaño de la sopa
$sql = "SELECT palabra FROM palabras WHERE CHAR_LENGTH(palabra) <= ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $tamano);
$stmt->execute();
$resultado = $stmt->get_result();

$palabrasPosibles = [];
while ($row = $resultado->fetch_assoc()) {
    $palabrasPosibles[] = strtoupper($row['palabra']); // Asegura que estén en mayúsculas
}

$stmt->close();
$conexion->close();

if (empty($palabrasPosibles)) {
    die("No hay palabras adecuadas en la base de datos para el tamaño seleccionado.");
}


// Seleccionar una palabra aleatoria
if (!isset($_GET['palabra'])) {
    die("No se recibió ninguna palabra.");
}
$palabra = strtoupper(trim($_GET['palabra']));


if ($tamano < 7 || $tamano > 15) {
    die("Tamaño inválido.");
}

$_SESSION['inicio'] = time();
$_SESSION['palabra'] = $palabra;
$_SESSION['nombre'] = $nombre;
$_SESSION['tamano'] = $tamano;

// Inicializar la matriz
$matriz = array_fill(0, $tamano, array_fill(0, $tamano, ''));

// Generar letras aleatorias
for ($i = 0; $i < $tamano; $i++) {
    for ($j = 0; $j < $tamano; $j++) {
        $matriz[$i][$j] = chr(rand(65, 90)); // Letras A-Z
    }
}

// Insertar la palabra en dirección aleatoria
$direcciones = ['H', 'V', 'D', 'HR', 'VR', 'DR']; // Horizontal, Vertical, Diagonal y sus reversas
$direccion = $direcciones[rand(0, count($direcciones) - 1)];
$insertada = false;

while (!$insertada) {
    $fila = rand(0, $tamano - 1);
    $col = rand(0, $tamano - 1);

    $ok = true;
    $len = strlen($palabra);

    // Verifica si cabe en la dirección elegida
// En juego.php, dentro del bucle while(!$insertada) y el switch($direccion)

    switch ($direccion) {
        case 'H': // Horizontal (¡NO CAMBIAR ESTE!)
            if ($col + $len <= $tamano) {
                for ($i = 0; $i < $len; $i++) $matriz[$fila][$col + $i] = $palabra[$i];
                $insertada = true;
            }
            break;
        case 'HR': // Horizontal Reversa (¡CAMBIAR ESTE!)
            if ($col - $len + 1 >= 0) { // <-- CAMBIO AQUÍ: de -1 a 0, y el +1 para el inicio de la palabra
                for ($i = 0; $i < $len; $i++) $matriz[$fila][$col - $i] = $palabra[$i];
                $insertada = true;
            }
            break;
        case 'V': // Vertical (¡NO CAMBIAR ESTE!)
            if ($fila + $len <= $tamano) {
                for ($i = 0; $i < $len; $i++) $matriz[$fila + $i][$col] = $palabra[$i];
                $insertada = true;
            }
            break;
        case 'VR': // Vertical Reversa (¡CAMBIAR ESTE!)
            if ($fila - $len + 1 >= 0) { // <-- CAMBIO AQUÍ: de -1 a 0, y el +1 para el inicio de la palabra
                for ($i = 0; $i < $len; $i++) $matriz[$fila - $i][$col] = $palabra[$i];
                $insertada = true;
            }
            break;
        case 'D': // Diagonal (¡NO CAMBIAR ESTE!)
            if ($fila + $len <= $tamano && $col + $len <= $tamano) {
                for ($i = 0; $i < $len; $i++) $matriz[$fila + $i][$col + $i] = $palabra[$i];
                $insertada = true;
            }
            break;
        case 'DR': // Diagonal Reversa (arriba-izquierda) (¡CAMBIAR ESTE!)
            if ($fila - $len + 1 >= 0 && $col - $len + 1 >= 0) { // <-- CAMBIO AQUÍ: de -1 a 0, y el +1 para el inicio de la palabra
                for ($i = 0; $i < $len; $i++) $matriz[$fila - $i][$col - $i] = $palabra[$i];
                $insertada = true;
            }
            break;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Buscar la palabra</title>
    <style>
        table { border-collapse: collapse; }
        td {
            width: 40px; height: 40px;
            text-align: center; vertical-align: middle;
            border: 1px solid #333;
            cursor: pointer;
            font-size: 20px;
        }
        td.seleccionado {
            background-color: lightblue;
        }
        body {
            text-align: center;
        }
        table {
            margin-left: auto;
            margin-right: auto;
        }
        button:hover {
            background-color: gold;
        }
    </style>
    <link rel="stylesheet" href="style.css">
</head>
<body id="juego">
<h2>Buscar la palabra: <b><?php echo $palabra; ?></b></h2>
<form id="formJuego" action="verificar.php" method="POST">
    <input type="hidden" name="seleccion" id="seleccion">
    <table id="matriz">
        <?php
        for ($i = 0; $i < $tamano; $i++) {
            echo "<tr>";
            for ($j = 0; $j < $tamano; $j++) {
                echo "<td data-fila='$i' data-col='$j'>{$matriz[$i][$j]}";
                echo "<input type='hidden' name='letras[$i][$j]' value='{$matriz[$i][$j]}'>";
                echo "</td>";
            }
            echo "</tr>";
        }
        ?>
    </table><br>
    <div>Palabra que ha construido: <span id="construida"></span></div><br>
    <button type="button" onclick="reiniciar()">Reiniciar</button>
    <button type="submit">Enviar</button>
</form>

<script>
    const celdas = document.querySelectorAll("td");
    const seleccion = [];
    let palabra = "";
    let direccion = null;
    let celdaInicial = null;

    celdas.forEach(celda => {
        celda.addEventListener("click", () => {
            const fila = parseInt(celda.dataset.fila);
            const col = parseInt(celda.dataset.col);

            // Si es la primera selección
            if (seleccion.length === 0) {
                celda.classList.add("seleccionado");
                palabra += celda.textContent;
                seleccion.push([fila, col]);
                celdaInicial = { fila, col };
                document.getElementById("construida").innerText = palabra;
                document.getElementById("seleccion").value = JSON.stringify(seleccion);
                return;
            }

            // Si ya hay selecciones previas
            const ultimaSeleccion = seleccion[seleccion.length - 1];
            const ultimaFila = ultimaSeleccion[0];
            const ultimaCol = ultimaSeleccion[1];

            // Determinar la dirección si aún no está establecida
            if (direccion === null) {
                // Horizontal
                if (fila === ultimaFila && Math.abs(col - ultimaCol) === 1) {
                    direccion = 'H';
                }
                // Vertical
                else if (col === ultimaCol && Math.abs(fila - ultimaFila) === 1) {
                    direccion = 'V';
                }
                // Diagonal
                else if (Math.abs(fila - ultimaFila) === 1 && Math.abs(col - ultimaCol) === 1) {
                    direccion = 'D';
                } else {
                    alert("Debes seleccionar celdas adyacentes en horizontal, vertical o diagonal");
                    return;
                }
            }

            // Verificar que la nueva selección sigue la dirección establecida
            let valida = false;
            switch (direccion) {
                case 'H':
                    valida = (fila === ultimaFila) && (col === ultimaCol + 1 || col === ultimaCol - 1);
                    break;
                case 'V':
                    valida = (col === ultimaCol) && (fila === ultimaFila + 1 || fila === ultimaFila - 1);
                    break;
                case 'D':
                    valida = (Math.abs(fila - ultimaFila) === 1) && (Math.abs(col - ultimaCol) === 1);
                    // Verificar que mantiene la misma dirección diagonal
                    if (valida && seleccion.length > 1) {
                        const primeraFila = celdaInicial.fila;
                        const primeraCol = celdaInicial.col;
                        const pendiente = (ultimaFila - primeraFila) / (ultimaCol - primeraCol);
                        valida = ((fila - ultimaFila) / (col - ultimaCol)) === pendiente;
                    }
                    break;
            }

            if (valida && !celda.classList.contains("seleccionado")) {
                celda.classList.add("seleccionado");
                palabra += celda.textContent;
                seleccion.push([fila, col]);
                document.getElementById("construida").innerText = palabra;
                document.getElementById("seleccion").value = JSON.stringify(seleccion);
            } else if (!valida) {
                alert("Solo puedes seleccionar celdas en la misma dirección (horizontal, vertical o diagonal)");
            }
        });
    });

    function reiniciar() {
        palabra = "";
        seleccion.length = 0;
        direccion = null;
        celdaInicial = null;
        document.getElementById("construida").innerText = "";
        document.getElementById("seleccion").value = "";
        celdas.forEach(c => c.classList.remove("seleccionado"));
    }
</script>
</body>
</html>