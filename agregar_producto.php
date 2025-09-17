<?php
// Conectar a la base de datos
include 'php/db_connect.php';

// Verificar si el formulario ha sido enviado
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Recoger datos del formulario
    $nombre = $_POST['nombre'];
    $categoria = $_POST['categoria'];
    $codigo = $_POST['codigo'];
    $stock = $_POST['stock'];
    $descripcion = $_POST['descripcion'];
    $precioVenta = $_POST['precioVenta']; // Nuevo campo

    // Preparar y ejecutar la consulta de inserción
    $query = "INSERT INTO productos (nombre, categoria, codigo, stock, descripcion, precioVenta) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ssssss", $nombre, $categoria, $codigo, $stock, $descripcion, $precioVenta);

    if ($stmt->execute()) {
        // Redirigir a productos.php si la inserción fue exitosa
        header("Location: productos.php");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}

// Obtener las categorías para el menú desplegable
$categoriasQuery = "SELECT id, nombre FROM categorias";
$categoriasResult = $conn->query($categoriasQuery);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agregar Producto - Sistema de Inventario</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Enlace al archivo CSS externo -->
    <link rel="stylesheet" href="css/tablas.css">
</head>
<body>
    <!-- Navbar superior (fijo sobre el sidebar) -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
      <div class="container-fluid">
        <!-- Título del sistema -->
        <a class="navbar-brand" href="sistema.html">TecnoCore</a>
        
        <!-- Botón para colapsar el navbar en pantallas pequeñas -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" 
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        
        <!-- Área de usuario a la derecha -->
        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
          <ul class="navbar-nav">
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="#" id="navbarUserDropdown" role="button" 
                 data-bs-toggle="dropdown" aria-expanded="false">
                <i class="bi bi-person-circle"></i> Usuario
              </a>
              <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarUserDropdown">
                <li><a class="dropdown-item" href="#">Perfil</a></li>
                <li><a class="dropdown-item" href="#">Configuración</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="#">Cerrar Sesión</a></li>
              </ul>
            </li>
          </ul>
        </div>
      </div>
    </nav>

     <!-- Sidebar -->
    <div id="sidebar">
      <ul class="nav flex-column">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="#">Inicio</a>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="inventoryDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Inventario
          </a>
          <ul class="dropdown-menu" aria-labelledby="inventoryDropdown">
            <li><a class="dropdown-item" href="productos.php">Productos</a></li>
            <li><a class="dropdown-item" href="categorias.php">Categorías</a></li>
          </ul>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="ventasDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Ventas
          </a>
          <ul class="dropdown-menu" aria-labelledby="inventoryDropdown">
            <li><a class="dropdown-item" href="clientes.php">Clientes</a></li>
            <li><a class="dropdown-item" href="ventas.php">Ventas</a></li>
          </ul>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="acceso.php">Acceso</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="pronostico.php">Pronóstico</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="productividad.php">Productividad</a></li>
          <li class="nav-item">
            <a class="nav-link" href="clasificacion_abc.php">Clasificacion ABC</a></li>
            <li class="nav-item">
              <a class="nav-link" href="capacidad.php">Capacidad</a></li>
              <li class="nav-item">
              <a class="nav-link" href="planificacion_inicio.php">Planificacion agregada</a></li>
              <li class="nav-item">
                <a class="nav-link" href="secuenciacion.php">Secuenciacion</a></li>
              <li class="nav-item">
                <a class="nav-link" href="index.html">SALIR</a></li>
        </li>
      </ul>
    </div>

    <!-- Contenido de la página -->
    <div id="content">
        <div class="container mt-5">
            <h1>Agregar Producto</h1>
            <form method="post" action="">
                <div class="mb-3">
                    <label for="productName" class="form-label">Nombre</label>
                    <input type="text" class="form-control" id="productName" name="nombre" required>
                </div>
                <div class="mb-3">
                    <label for="productCategory" class="form-label">Categoría</label>
                    <select class="form-select" id="productCategory" name="categoria" required>
                        <option value="" disabled selected>Seleccione una categoría</option>
                        <?php while ($categoria = $categoriasResult->fetch_assoc()): ?>
                            <option value="<?php echo htmlspecialchars($categoria['nombre']); ?>"><?php echo htmlspecialchars($categoria['nombre']); ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="productCode" class="form-label">Código</label>
                    <input type="text" class="form-control" id="productCode" name="codigo" required>
                </div>
                <div class="mb-3">
                    <label for="productStock" class="form-label">Stock</label>
                    <input type="number" class="form-control" id="productStock" name="stock" required>
                </div>
                <div class="mb-3">
                <label for="precioVenta" class="form-label">Precio de Venta</label>
                <input type="number" step="0.01" class="form-control" id="precioVenta" name="precioVenta" required>
                </div>
                <div class="mb-3">
                    <label for="productDescription" class="form-label">Descripción</label>
                    <textarea class="form-control" id="productDescription" name="descripcion" rows="3" required></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Agregar</button>
            </form>
        </div>
    </div>

    <!-- Bootstrap JS y dependencias (Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
