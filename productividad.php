<?php
// Conectar a la base de datos
include 'php/db_connect.php';

// Verificar si se ha enviado el formulario para calcular la productividad
if (isset($_POST['calculate'])) {
    $produccionTotal = floatval($_POST['produccionTotal']);
    $horasTrabajadas = floatval($_POST['horasTrabajadas']);
    $costoMateriales = floatval($_POST['costoMateriales']);
    $costoCapital = floatval($_POST['costoCapital']);
    
    // Calcular la productividad del trabajo
    if ($horasTrabajadas > 0) {
        $productividadTrabajo = $produccionTotal / $horasTrabajadas;
    } else {
        $productividadTrabajo = 0;
    }
    
    // Calcular la productividad del capital
    if ($costoCapital > 0) {
        $productividadCapital = $produccionTotal / $costoCapital;
    } else {
        $productividadCapital = 0;
    }
    
    // Calcular la productividad de los recursos
    $costoTotalRecursos = $costoMateriales + $costoCapital;
    if ($costoTotalRecursos > 0) {
        $productividadRecursos = $produccionTotal / $costoTotalRecursos;
    } else {
        $productividadRecursos = 0;
    }
    
    // Calcular el costo por unidad
    if ($produccionTotal > 0) {
        $costoPorUnidad = ($costoMateriales + $costoCapital) / $produccionTotal;
    } else {
        $costoPorUnidad = 0;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Productividad - Sistema de Inventario</title>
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
        <h1>Calcular la Productividad</h1>
        <form method="post" action="">
            <div class="mb-3">
                <label for="produccionTotal" class="form-label">Producción Total (unidades)</label>
                <input type="number" step="0.01" class="form-control" id="produccionTotal" name="produccionTotal" required>
            </div>
            <div class="mb-3">
                <label for="horasTrabajadas" class="form-label">Horas Trabajadas</label>
                <input type="number" step="0.01" class="form-control" id="horasTrabajadas" name="horasTrabajadas" required>
            </div>
            <div class="mb-3">
                <label for="costoMateriales" class="form-label">Costo de Materiales</label>
                <input type="number" step="0.01" class="form-control" id="costoMateriales" name="costoMateriales" required>
            </div>
            <div class="mb-3">
                <label for="costoCapital" class="form-label">Costo de Capital</label>
                <input type="number" step="0.01" class="form-control" id="costoCapital" name="costoCapital" required>
            </div>
            <button type="submit" name="calculate" class="btn btn-primary">Calcular</button>
        </form>

        <?php if (isset($productividadTrabajo)): ?>
            <div class="mt-4">
                <h2>Resultados</h2>
                <div class="row">
                    <div class="col-md-3">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">Productividad del Trabajo</h5>
                                <p class="card-text"><?php echo number_format($productividadTrabajo, 2); ?> unidades por hora</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">Productividad del Capital</h5>
                                <p class="card-text"><?php echo number_format($productividadCapital, 2); ?> unidades por unidad de capital</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">Productividad de los Recursos</h5>
                                <p class="card-text"><?php echo number_format($productividadRecursos, 2); ?> unidades por unidad de costo total de recursos</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">Costo por Unidad</h5>
                                <p class="card-text"><?php echo number_format($costoPorUnidad, 2); ?> unidades monetarias</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- Bootstrap JS y dependencias (Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
