<?php
require 'db.php';
/** @var PDO $pdo */
$stmt = $pdo->query("SELECT * FROM resultados ORDER BY fecha DESC");

echo "<h2>Historial de Resultados</h2>";
echo "<table border='1'>
<tr><th>Jugador</th><th>Palabra</th><th>Tiempo (s)</th><th>Resultado</th><th>Fecha</th></tr>";

while ($fila = $stmt->fetch()) {
    echo "<tr>";
    echo "<td>{$fila['nombre']}</td>";
    echo "<td>{$fila['palabra']}</td>";
    echo "<td>{$fila['tiempo']}</td>";
    echo "<td>" . ($fila['correcto'] ? "Correcto" : "Incorrecto") . "</td>";
    echo "<td>{$fila['fecha']}</td>";
    echo "</tr>";
}
echo "</table><br><a href='index.php'>Volver al inicio</a>";
