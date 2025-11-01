<?php
require 'db.php';
/** @var PDO $pdo */
?>
<!DOCTYPE html>
<html>
<head>
    <title>Guardar Récord</title>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nombre = isset($_POST['nombre']) ? trim($_POST['nombre']) : '';
        $palabra = isset($_POST['palabra']) ? trim($_POST['palabra']) : '';
        $tiempo = isset($_POST['tiempo']) ? intval($_POST['tiempo']) : 0;
        $tamano = isset($_POST['tamano']) ? intval($_POST['tamano']) : 0;

        $errores = [];

        if (empty($nombre)) $errores[] = "Nombre vacío";
        if (empty($palabra)) $errores[] = "Palabra vacía";
        if ($tiempo <= 0) $errores[] = "Tiempo no válido (≤ 0)";
        if ($tamano < 7 || $tamano > 15) $errores[] = "Tamaño no válido (<7 o >15)";

        if (!empty($errores)) {
            echo '<div class="alert alert-danger"><strong>❌ Errores encontrados:</strong><ul>';
            foreach ($errores as $error) {
                echo "<li>$error</li>";
            }
            echo '</ul><a href="index.php" class="btn btn-secondary mt-3">Volver al inicio</a></div>';
        } else {
            try {
                $stmt = $pdo->prepare("SELECT id, tiempo_segundos FROM records WHERE tamano = :tamano AND palabra = :palabra");
                $stmt->bindParam(':tamano', $tamano, PDO::PARAM_INT);
                $stmt->bindParam(':palabra', $palabra, PDO::PARAM_STR);
                $stmt->execute();
                $record_existente = $stmt->fetch(PDO::FETCH_ASSOC);

                if ($record_existente) {
                    if ($tiempo < $record_existente['tiempo_segundos']) {
                        $stmt = $pdo->prepare(
                            "UPDATE records SET
                            nombre_jugador = :nombre,
                            tiempo_segundos = :tiempo,
                            fecha = CURRENT_TIMESTAMP
                            WHERE id = :id"
                        );
                        $stmt->bindParam(':nombre', $nombre, PDO::PARAM_STR);
                        $stmt->bindParam(':tiempo', $tiempo, PDO::PARAM_INT);
                        $stmt->bindParam(':id', $record_existente['id'], PDO::PARAM_INT);
                        $stmt->execute();
                        echo '<div class="alert alert-success">✅ ¡Nuevo récord personal para esta palabra y tamaño!</div>';
                    } else {
                        echo '<div class="alert alert-info">ℹ️ Tu tiempo actual (' . $tiempo . 's) no superó el récord existente (' . $record_existente['tiempo_segundos'] . 's).</div>';
                    }
                } else {
                    $stmt = $pdo->prepare(
                        "INSERT INTO records (nombre_jugador, tamano, palabra, tiempo_segundos)
                        VALUES (:nombre, :tamano, :palabra, :tiempo)"
                    );
                    $stmt->bindParam(':nombre', $nombre, PDO::PARAM_STR);
                    $stmt->bindParam(':tamano', $tamano, PDO::PARAM_INT);
                    $stmt->bindParam(':palabra', $palabra, PDO::PARAM_STR);
                    $stmt->bindParam(':tiempo', $tiempo, PDO::PARAM_INT);
                    $stmt->execute();
                    echo '<div class="alert alert-success">✅ ¡Récord guardado exitosamente!</div>';
                }
                echo '<a href="index.php" class="btn btn-primary mt-3">Volver al inicio</a>';

            } catch (PDOException $e) {
                echo '<div class="alert alert-danger">❌ Error al guardar/actualizar el récord: ' . htmlspecialchars($e->getMessage()) . '</div>';
            }
        }
    } else {
        echo '<div class="alert alert-warning">⚠️ Acceso no permitido.</div>';
    }
    ?>
</div>
</body>
</html>


