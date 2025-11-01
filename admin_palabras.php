<?php
require 'db.php'; // Incluimos la conexión PDO
/** @var PDO $pdo */
$mensaje = ''; // Para mostrar mensajes de éxito o error

// --- Lógica para ELIMINAR una palabra ---
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $id_a_eliminar = intval($_GET['id']);
    try {
        $stmt = $pdo->prepare("DELETE FROM palabras WHERE id = :id");
        $stmt->bindParam(':id', $id_a_eliminar, PDO::PARAM_INT);
        $stmt->execute();
        $mensaje = "<p style='color: green;'>Palabra eliminada exitosamente.</p>";
    } catch (PDOException $e) {
        $mensaje = "<p style='color: red;'>Error al eliminar la palabra: " . $e->getMessage() . "</p>";
    }
}

// --- Lógica para AÑADIR/ACTUALIZAR una palabra ---
if (isset($_POST['submit_palabra'])) {
    $palabra = trim($_POST['palabra']);
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;

    if (empty($palabra)) {
        $mensaje = "<p style='color: red;'>La palabra no puede estar vacía.</p>";
    } else {
        try {
            if ($id > 0) {
                // Actualizar palabra existente
                $stmt = $pdo->prepare("UPDATE palabras SET palabra = :palabra WHERE id = :id");
                $stmt->bindParam(':palabra', $palabra, PDO::PARAM_STR);
                $stmt->bindParam(':id', $id, PDO::PARAM_INT);
                $stmt->execute();
                $mensaje = "<p style='color: green;'>Palabra actualizada exitosamente.</p>";
            } else {
                // Insertar nueva palabra
                $stmt = $pdo->prepare("INSERT INTO palabras (palabra) VALUES (:palabra)");
                $stmt->bindParam(':palabra', $palabra, PDO::PARAM_STR);
                $stmt->execute();
                $mensaje = "<p style='color: green;'>Palabra añadida exitosamente.</p>";
            }
        } catch (PDOException $e) {
            // Manejar error de palabra duplicada (si tienes un UNIQUE constraint)
            if ($e->getCode() == '23000') { // Código para violación de integridad (ej: clave duplicada)
                $mensaje = "<p style='color: red;'>Error: La palabra '{$palabra}' ya existe.</p>";
            } else {
                $mensaje = "<p style='color: red;'>Error al guardar la palabra: " . $e->getMessage() . "</p>";
            }
        }
    }
}

// --- Obtener la palabra para editar (si se ha enviado un ID) ---
$palabra_a_editar = ['id' => 0, 'palabra' => ''];
if (isset($_GET['action']) && $_GET['action'] == 'edit' && isset($_GET['id'])) {
    $id_editar = intval($_GET['id']);
    $stmt = $pdo->prepare("SELECT id, palabra FROM palabras WHERE id = :id");
    $stmt->bindParam(':id', $id_editar, PDO::PARAM_INT);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($result) {
        $palabra_a_editar = $result;
    } else {
        $mensaje = "<p style='color: orange;'>Palabra no encontrada para editar.</p>";
    }
}

// --- Obtener todas las palabras para mostrar en la tabla ---
$stmt = $pdo->query("SELECT id, palabra FROM palabras ORDER BY palabra ASC");
$palabras = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Administrar Palabras</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        h1, h2 { color: #333; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        form { margin-bottom: 20px; padding: 15px; border: 1px solid #eee; background-color: #f9f9f9; }
        input[type="text"], input[type="submit"] { padding: 8px; margin-right: 10px; }
        input[type="submit"] { background-color: #4CAF50; color: white; border: none; cursor: pointer; }
        input[type="submit"]:hover { background-color: #45a049; }
        .btn-edit { background-color: #008CBA; }
        .btn-edit:hover { background-color: #007bb5; }
        .btn-delete { background-color: #f44336; }
        .btn-delete:hover { background-color: #da190b; }
        .mensaje { margin-bottom: 15px; padding: 10px; border-radius: 5px; }
        .mensaje p { margin: 0; }
        .mensaje.success { background-color: #d4edda; color: #155724; border-color: #c3e6cb; }
        .mensaje.error { background-color: #f8d7da; color: #721c24; border-color: #f5c6cb; }
        .mensaje.warning { background-color: #fff3cd; color: #856404; border-color: #ffeeba; }
    </style>
    <script>
        function confirmarEliminar(palabra) {
            return confirm("¿Estás seguro de que quieres eliminar la palabra '" + palabra + "'?");
        }
    </script>
</head>
<body>
<h1>Administrar Palabras para Sopa de Letras</h1>

<?php if ($mensaje): ?>
    <div class="mensaje <?php echo (strpos($mensaje, 'exitosamente') !== false) ? 'success' : ((strpos($mensaje, 'Error') !== false) ? 'error' : 'warning'); ?>">
        <?php echo $mensaje; ?>
    </div>
<?php endif; ?>

<h2><?php echo ($palabra_a_editar['id'] > 0) ? 'Editar Palabra' : 'Añadir Nueva Palabra'; ?></h2>
<form action="admin_palabras.php" method="POST">
    <input type="hidden" name="id" value="<?php echo htmlspecialchars($palabra_a_editar['id']); ?>">
    <label for="palabra">Palabra:</label>
    <input type="text" id="palabra" name="palabra" value="<?php echo htmlspecialchars($palabra_a_editar['palabra']); ?>" required>
    <input type="submit" name="submit_palabra" value="<?php echo ($palabra_a_editar['id'] > 0) ? 'Actualizar Palabra' : 'Añadir Palabra'; ?>">
    <?php if ($palabra_a_editar['id'] > 0): ?>
        <a href="admin_palabras.php">Cancelar Edición</a>
    <?php endif; ?>
</form>

<h2>Lista de Palabras</h2>
<?php if (empty($palabras)): ?>
    <p>No hay palabras en la base de datos.</p>
<?php else: ?>
    <table>
        <thead>
        <tr>
            <th>ID</th>
            <th>Palabra</th>
            <th>Longitud</th>
            <th>Acciones</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($palabras as $p): ?>
            <tr>
                <td><?php echo htmlspecialchars($p['id']); ?></td>
                <td><?php echo htmlspecialchars($p['palabra']); ?></td>
                <td><?php echo strlen($p['palabra']); ?></td>
                <td>
                    <a href="admin_palabras.php?action=edit&id=<?php echo htmlspecialchars($p['id']); ?>" class="btn-edit">Editar</a>
                    <a href="admin_palabras.php?action=delete&id=<?php echo htmlspecialchars($p['id']); ?>" class="btn-delete" onclick="return confirmarEliminar('<?php echo htmlspecialchars($p['palabra']); ?>');">Eliminar</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
<br>
<a href="index.php">Volver al inicio del juego</a>
</body>
</html>