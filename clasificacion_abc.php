<?php
// Conectar a la base de datos
include 'php/db_connect.php';

// Obtener los datos básicos de los productos
$query = "SELECT codigo, stock, precioVenta FROM productos";
$result = $conn->query($query);

// Verificar si la consulta ha tenido éxito
if ($result === false) {
    die('Error en la consulta: ' . $conn->error);
}

// Obtener todos los productos
$productos = [];
$totalCosto = 0;
while ($row = $result->fetch_assoc()) {
    // Calcula el costo total en PHP
    $row['costo_total'] = $row['stock'] * $row['precioVenta'];
    $productos[] = $row;
    $totalCosto += $row['costo_total']; 
}

// Ordenar los productos por costo_total en orden descendente
usort($productos, function($a, $b) {
    return $b['costo_total'] <=> $a['costo_total'];
});

// Calcular el porcentaje y el porcentaje acumulado
$costoAcumulado = 0;
foreach ($productos as &$producto) {
    $producto['porcentaje'] = ($producto['costo_total'] / $totalCosto) * 100;
    $costoAcumulado += $producto['porcentaje'];
    $producto['porcentaje_acumulado'] = $costoAcumulado;
}
unset($producto); // Rompe la referencia con el último elemento

// Clasificar productos en A, B, C
foreach ($productos as &$producto) {
    if ($producto['porcentaje_acumulado'] <= 80) {
        $producto['clase'] = 'A';
    } elseif ($producto['porcentaje_acumulado'] <= 95) {
        $producto['clase'] = 'B';
    } else {
        $producto['clase'] = 'C';
    }
}
unset($producto); // Rompe la referencia con el último elemento

// Cerrar la conexión
$conn->close();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clasificación ABC</title>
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
    <div id="content" class="container mt-5">
        <h1>Clasificación ABC de Productos</h1>
        <table class="table">
            <thead>
                <tr>
                    <th>Código</th>
                    <th>Costo</th>
                    <th>Existencia</th>
                    <th>Costo Total</th>
                    <th>Porcentaje</th>
                    <th>% Acumulado</th>
                    <th>Clase</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($productos as $producto): ?>
                <tr>
                    <td><?php echo htmlspecialchars($producto['codigo']); ?></td>
                    <td><?php echo number_format($producto['costo_total'] / $producto['stock'], 2); ?></td>
                    <td><?php echo htmlspecialchars($producto['stock']); ?></td>
                    <td><?php echo number_format($producto['costo_total'], 2); ?></td>
                    <td><?php echo number_format($producto['porcentaje'], 2); ?>%</td>
                    <td><?php echo number_format($producto['porcentaje_acumulado'], 2); ?>%</td>
                    <td><?php echo htmlspecialchars($producto['clase']); ?></td>
                </tr>
                <?php endforeach; ?>
                <tr>
                    <td colspan="3" class="text-end"><strong>Total</strong></td>
                    <td><?php echo number_format($totalCosto, 2); ?></td>
                    <td colspan="3"></td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
