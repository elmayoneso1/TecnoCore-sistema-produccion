<?php
// Conectar a la base de datos
include 'php/db_connect.php';

// Verificar si se ha enviado el formulario para agregar una categoría
if (isset($_POST['add'])) {
    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];

    $insertQuery = "INSERT INTO categorias (nombre, descripcion) VALUES (?, ?)";
    $stmt = $conn->prepare($insertQuery);
    $stmt->bind_param('ss', $nombre, $descripcion);
    $stmt->execute();
    $stmt->close();
    header("Location: categorias.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agregar Categoría - Sistema de Inventario</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Enlace al archivo CSS externo -->
    <link rel="stylesheet" href="css/categorias.css">
</head>
<body>
    
    <!-- Contenido de la página -->
    <div class="container mt-5">
        <h1>Agregar Categoría</h1>
        <form method="post" action="">
            <div class="mb-3">
                <label for="categoryName" class="form-label">Nombre</label>
                <input type="text" class="form-control" id="categoryName" name="nombre" required>
            </div>
            <div class="mb-3">
                <label for="categoryDescription" class="form-label">Descripción</label>
                <textarea class="form-control" id="categoryDescription" name="descripcion" rows="3" required></textarea>
            </div>
            <button type="submit" name="add" class="btn btn-primary">Agregar</button>
        </form>
    </div>

    <!-- Bootstrap JS y dependencias (Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
