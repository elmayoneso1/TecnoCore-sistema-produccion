<?php
// Conectar a la base de datos
include 'php/db_connect.php';

// Consulta para obtener clientes
$clientesQuery = "SELECT nombre FROM clientes";
$clientesResult = $conn->query($clientesQuery);

// Consulta para obtener productos
$productosQuery = "SELECT id, nombre FROM productos";
$productosResult = $conn->query($productosQuery);

// Verificar si se ha enviado una solicitud de eliminación
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $deleteQuery = "DELETE FROM ventas WHERE id = ?";
    $stmt = $conn->prepare($deleteQuery);
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $stmt->close();
    header("Location: ventas.php");
    exit();
}

// Verificar si se ha enviado una solicitud de actualización
if (isset($_POST['update'])) {
    $id = intval($_POST['id']);
    $fecha = $_POST['fecha'];
    $cliente = $_POST['cliente'];
    $producto_id = intval($_POST['producto_id']);
    $cantidad_vendida = intval($_POST['cantidad_vendida']);
    $total_venta = $_POST['total_venta'];

    $updateQuery = "UPDATE ventas SET fecha = ?, cliente = ?, producto_id = ?, cantidad_vendida = ?, total_venta = ? WHERE id = ?";
    $stmt = $conn->prepare($updateQuery);
    $stmt->bind_param('ssiiii', $fecha, $cliente, $producto_id, $cantidad_vendida, $total_venta, $id);
    $stmt->execute();
    $stmt->close();
    header("Location: ventas.php");
    exit();
}

// Manejar búsqueda
$searchQuery = "";
if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search = '%' . $conn->real_escape_string($_GET['search']) . '%';
    $searchQuery = " WHERE cliente LIKE ? OR fecha LIKE ?";
}

// Obtener ventas de la base de datos
$query = "SELECT * FROM ventas" . $searchQuery;
$stmt = $conn->prepare($query);

if ($searchQuery) {
    $stmt->bind_param('ss', $search, $search);
}

$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ventas - Sistema de Inventario</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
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
        <h1>Ventas</h1>
        <form method="get" action="" class="mb-3">
            <input type="text" name="search" placeholder="Buscar ventas" class="form-control" value="<?php echo htmlspecialchars(isset($_GET['search']) ? $_GET['search'] : ''); ?>" />
        </form>
        <a href="agregar_venta.php" class="btn btn-primary btn-lg mb-3">Agregar Venta</a>

        <!-- Tabla de ventas -->
        <div class="container">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Opciones</th>
                        <th>Fecha</th>
                        <th>Cliente</th>
                        <th>Producto ID</th>
                        <th>Producto</th>
                        <th>Cantidad Vendida</th>
                        <th>Total Venta</th>
                    </tr>
                </thead>
                    <tbody>
        <?php if ($result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td>
                        <!-- Elimina el enlace de editar y deja solo el enlace de eliminar -->
                        <a href="ventas.php?delete=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Estás seguro de que deseas eliminar esta venta?');">Eliminar</a>
                    </td>
                    <td><?php echo htmlspecialchars($row['fecha']); ?></td>
                    <td><?php echo htmlspecialchars($row['cliente']); ?></td>
                    <td><?php echo htmlspecialchars($row['producto_id']); ?></td>
                    <td>
                        <?php
                        // Obtener nombre del producto
                        $productoQuery = "SELECT nombre FROM productos WHERE id = ?";
                        $productoStmt = $conn->prepare($productoQuery);
                        $productoStmt->bind_param('i', $row['producto_id']);
                        $productoStmt->execute();
                        $productoResult = $productoStmt->get_result();
                        $producto = $productoResult->fetch_assoc();
                        echo htmlspecialchars($producto['nombre']);
                        $productoStmt->close();
                        ?>
                    </td>
                    <td><?php echo htmlspecialchars($row['cantidad_vendida']); ?></td>
                    <td><?php echo htmlspecialchars($row['total_venta']); ?></td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="7">No hay ventas para mostrar</td>
            </tr>
        <?php endif; ?>
    </tbody>
            </table>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
