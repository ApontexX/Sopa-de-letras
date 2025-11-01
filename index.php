<?php
require 'db.php'; // Asegúrate de que db.php esté incluido y use PDO
/** @var PDO $pdo */
$tamanoSeleccionado = isset($_GET['tamano']) ? intval($_GET['tamano']) : null;
$nombre = isset($_GET['nombre']) ? $_GET['nombre'] : '';
$palabrasDisponibles = [];

// --- Lógica para cargar palabras para el juego (ya la tienes, adaptada a PDO si no lo hiciste) ---
if ($tamanoSeleccionado) {
    // Usar la conexión PDO del archivo db.php
    $sql = "SELECT palabra FROM palabras WHERE LENGTH(palabra) <= :tamano";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':tamano', $tamanoSeleccionado, PDO::PARAM_INT);
    $stmt->execute();
    $resultado = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($resultado as $row) {
        $palabrasDisponibles[] = strtoupper($row['palabra']);
    }
}

// --- Lógica para obtener y organizar los récords ---
$all_records_flat = []; // Usaremos esta lista plana para una sola tabla
$error_records = '';
try {
    // CAMBIO AQUI: Ordenamos por tamaño y luego por tiempo
    $stmt = $pdo->query("SELECT * FROM records ORDER BY tamano ASC, tiempo_segundos ASC");
    $all_records_flat = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    $error_records = "Error al cargar los récords: " . $e->getMessage();
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Sopa de Letras</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        h1, h2 { color: #333; }
        form { margin-bottom: 20px; padding: 15px; border: 1px solid #eee; background-color: #f9f9f9; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .record-section { margin-top: 40px; }
        .record-table-container { margin-bottom: 30px; } /* Esto ya no lo necesitamos, pero lo dejo por si acaso */
    </style>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="record-table-container">
    <div class="row">
        <div class="col-12 text-center">
        <h2>Bienvenido a la <span class="badge text-bg-primary">Sopa de Letras</span></h2><br>
            <div class="alert alert-primary" role="alert">
                Esta Pagina fue hecha por Luis Miguel Aponte
            </div>
        <form method="GET" action="" class="">
            <label class="form-label">Nombre del jugador:</label>
            <input type="text" name="nombre" value="<?php echo htmlspecialchars($nombre); ?>" required class="form-control"><br><br>

            <label class="form-label">Tamaño de la sopa (7-15):</label>
            <input type="number" name="tamano" min="7" max="15" value="<?php echo $tamanoSeleccionado ?: ''; ?>" required>
            <input type="submit" value="Cargar palabras" id="Comen"><br><br>
        </form>

        <?php if ($tamanoSeleccionado && $nombre): ?>
        <?php if (count($palabrasDisponibles) > 0): ?>
                <form method="GET" action="juego.php">
                    <input type="hidden" name="nombre" value="<?php echo htmlspecialchars($nombre); ?>">
                    <input type="hidden" name="tamano" value="<?php echo $tamanoSeleccionado; ?>">

                    <label >Selecciona una palabra:</label>
                <select name="palabra" required>
                    <?php foreach ($palabrasDisponibles as $palabra): ?>
                    <option value="<?php echo $palabra; ?>"><?php echo $palabra; ?></option>
                    <?php endforeach; ?>
                </select><br><br>

                <input type="submit" value="Comenzar Juego" id="Comen">
        </form>
            <?php else: ?>
            <p><strong>No hay palabras disponibles para ese tamaño.</strong></p>
        <?php endif; ?>
        <?php endif; ?>

<hr>
        </div>
    </div>
<div class="record-section text-center text-justify">
    <h2 id="records">Mejores Récords (Todos los Tamaños)</h2>
    <?php if ($error_records): ?>
        <p style='color: red;'><?php echo $error_records; ?></p>
    <?php elseif (empty($all_records_flat)): ?>
        <p>No hay récords registrados aún.</p>
    <?php else: ?>
        <table>
            <thead>
            <tr>
                <th>Tamaño</th> <th>Palabra</th>
                <th>Jugador con Récord</th>
                <th>Tiempo (s)</th>
                <th>Fecha del Récord</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($all_records_flat as $record): ?>
                <tr>
                    <td><?php echo htmlspecialchars($record['tamano']); ?>x<?php echo htmlspecialchars($record['tamano']); ?></td> <td><?php echo htmlspecialchars($record['palabra']); ?></td>
                    <td><?php echo htmlspecialchars($record['nombre_jugador']); ?></td>
                    <td><?php echo htmlspecialchars($record['tiempo_segundos']); ?></td>
                    <td><?php echo htmlspecialchars($record['fecha']); ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<br>
<hr>
    <div class="col-12">
<h3><span class="badge text-bg-danger">CRUD!</span></h3>
<ul>
    <li><a class="btn btn-warning" href="admin_palabras.php" role="button">Administrar Palabras</a></li>
</ul>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>