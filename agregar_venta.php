<?php
// Conectar a la base de datos
include 'php/db_connect.php';

// Obtener los clientes para el menú desplegable
$clientesQuery = "SELECT nombre FROM clientes";
$clientesResult = $conn->query($clientesQuery);

// Obtener los productos para el menú desplegable
$productosQuery = "SELECT id, nombre, precioVenta FROM productos";
$productosResult = $conn->query($productosQuery);

// Verificar si el formulario ha sido enviado
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Recoger datos del formulario
    $fecha = $_POST['fecha'];
    $cliente = $_POST['cliente'];
    $producto_id = $_POST['producto_id'];
    $cantidad_vendida = $_POST['cantidad_vendida'];
    $total_venta = $_POST['total_venta'];

    // Preparar y ejecutar la consulta de inserción
    $query = "INSERT INTO ventas (fecha, cliente, producto_id, cantidad_vendida, total_venta) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ssiii", $fecha, $cliente, $producto_id, $cantidad_vendida, $total_venta);

    if ($stmt->execute()) {
        // Redirigir a ventas.php si la inserción fue exitosa
        header("Location: ventas.php");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agregar Venta - Sistema de Inventario</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Enlace al archivo CSS externo -->
    <link rel="stylesheet" href="css/tablas.css">
    <!-- Script para manejar el cálculo del total de venta -->
    <script>
        function calcularTotal() {
            var productoSelect = document.getElementById('producto_id');
            var cantidad = document.getElementById('cantidad_vendida').value;
            var precio = productoSelect.options[productoSelect.selectedIndex].getAttribute('data-precio');
            
            if (precio && cantidad) {
                var total = precio * cantidad;
                document.getElementById('total_venta').value = total.toFixed(2);
            } else {
                document.getElementById('total_venta').value = '0.00';
            }
        }
    </script>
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
            <h1>Agregar Venta</h1>
            <form method="post" action="">
                <div class="mb-3">
                    <label for="fecha" class="form-label">Fecha</label>
                    <input type="date" class="form-control" id="fecha" name="fecha" required>
                </div>
                <div class="mb-3">
                    <label for="cliente" class="form-label">Cliente</label>
                    <select class="form-select" id="cliente" name="cliente" required>
                        <option value="" disabled selected>Seleccione un cliente</option>
                        <?php while ($cliente = $clientesResult->fetch_assoc()): ?>
                            <option value="<?php echo htmlspecialchars($cliente['nombre']); ?>"><?php echo htmlspecialchars($cliente['nombre']); ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="producto_id" class="form-label">Producto</label>
                    <select class="form-select" id="producto_id" name="producto_id" onchange="calcularTotal()" required>
                        <option value="" disabled selected>Seleccione un producto</option>
                        <?php while ($producto = $productosResult->fetch_assoc()): ?>
                            <option value="<?php echo htmlspecialchars($producto['id']); ?>" data-precio="<?php echo htmlspecialchars($producto['precioVenta']); ?>">
                                <?php echo htmlspecialchars($producto['nombre']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="cantidad_vendida" class="form-label">Cantidad Vendida</label>
                    <input type="number" class="form-control" id="cantidad_vendida" name="cantidad_vendida" oninput="calcularTotal()" required>
                </div>
                <div class="mb-3">
                    <label for="total_venta" class="form-label">Total Venta</label>
                    <input type="number" step="0.01" class="form-control" id="total_venta" name="total_venta" readonly>
                </div>
                <button type="submit" class="btn btn-primary">Agregar</button>
            </form>
        </div>
    </div>

    <!-- Bootstrap JS y dependencias (Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
