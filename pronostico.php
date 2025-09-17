<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pronóstico - Sistema de Inventario</title>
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
        <h1>Pronóstico del Año</h1>
        <button id="promedioMovilSimpleBtn" class="btn btn-primary mb-3">Promedio Móvil Simple</button>
        <button id="promedioMovilPonderadoBtn" class="btn btn-primary mb-3">Promedio Móvil Ponderado</button>
        <button id="suavizacionExponencialBtn" class="btn btn-primary mb-3">Suavización Exponencial</button>

        <!-- Formulario para Promedio Móvil Simple -->
        <div id="promedioMovilSimpleForm" class="d-none">
            <h2>Formulario de Promedio Móvil Simple</h2>
            <form action="generar_pronostico.php" method="POST">
                <div class="mb-3">
                    <label for="anio" class="form-label">Año</label>
                    <select id="anio" name="anio" class="form-select" required>
                        <?php
                        // Obtener años disponibles desde la base de datos
                        include 'php/db_connect.php';
                        $query = "SELECT DISTINCT YEAR(fecha) AS anio FROM ventas ORDER BY anio DESC";
                        $result = $conn->query($query);
                        while ($row = $result->fetch_assoc()) {
                            echo "<option value='" . $row['anio'] . "'>" . $row['anio'] . "</option>";
                        }
                        $conn->close();
                        ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="num_periodos" class="form-label">Número de Períodos</label>
                    <input type="number" id="num_periodos" name="num_periodos" class="form-control" min="2" required>
                </div>
                <button type="submit" class="btn btn-primary">Generar Pronóstico</button>
            </form>
        </div>

        <!-- Formulario para Promedio Móvil Ponderado -->
        <div id="promedioMovilPonderadoForm" class="d-none">
            <h2>Formulario de Promedio Móvil Ponderado</h2>
            <form action="agregar_pronostico2.php" method="post">
                <div class="mb-3">
                    <label for="anio">Año</label>
                    <select id="anio" name="anio" class="form-select" required>
                        <?php
                        // Obtener años disponibles desde la base de datos
                        include 'php/db_connect.php';
                        $query = "SELECT DISTINCT YEAR(fecha) AS anio FROM ventas ORDER BY anio DESC";
                        $result = $conn->query($query);
                        
                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                echo "<option value='" . $row['anio'] . "'>" . $row['anio'] . "</option>";
                            }
                        } else {
                            echo "<option value=''>No hay años disponibles</option>";
                        }
                        
                        $conn->close();
                        ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="periodos">Número de Períodos</label>
                    <input type="number" id="periodos" name="periodos" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label for="pesos">Pesos (separados por comas)</label>
                    <input type="text" id="pesos" name="pesos" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary">Generar Pronóstico</button>
            </form>
        </div>

        <!-- Formulario para Suavización Exponencial -->
        <div id="suavizacionExponencialForm" class="d-none">
            <h2>Formulario de Suavización Exponencial</h2>
            <form action="agregar_pronostico3.php" method="post">
                <div class="mb-3">
                    <label for="anio">Año</label>
                    <select id="anio" name="anio" class="form-select" required>
                        <?php
                        // Obtener años disponibles desde la base de datos
                        include 'php/db_connect.php';
                        $query = "SELECT DISTINCT YEAR(fecha) AS anio FROM ventas ORDER BY anio DESC";
                        $result = $conn->query($query);
                        
                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                echo "<option value='" . $row['anio'] . "'>" . $row['anio'] . "</option>";
                            }
                        } else {
                            echo "<option value=''>No hay años disponibles</option>";
                        }
                        
                        $conn->close();
                        ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="alpha">Constante de Suavizado (Alpha)</label>
                    <input type="number" id="alpha" name="alpha" class="form-control" min="0" max="1" step="0.01" required>
                </div>
                <button type="submit" class="btn btn-primary">Generar Pronóstico</button>
            </form>
        </div>
    </div>

    <!-- Script para manejo de botones y formularios -->
    <script>
    document.getElementById('promedioMovilSimpleBtn').addEventListener('click', function() {
        document.getElementById('promedioMovilSimpleForm').classList.remove('d-none');
        document.getElementById('promedioMovilPonderadoForm').classList.add('d-none');
        document.getElementById('suavizacionExponencialForm').classList.add('d-none');
    });

    document.getElementById('promedioMovilPonderadoBtn').addEventListener('click', function() {
        document.getElementById('promedioMovilPonderadoForm').classList.remove('d-none');
        document.getElementById('promedioMovilSimpleForm').classList.add('d-none');
        document.getElementById('suavizacionExponencialForm').classList.add('d-none');
    });

    document.getElementById('suavizacionExponencialBtn').addEventListener('click', function() {
        document.getElementById('suavizacionExponencialForm').classList.remove('d-none');
        document.getElementById('promedioMovilSimpleForm').classList.add('d-none');
        document.getElementById('promedioMovilPonderadoForm').classList.add('d-none');
    });
    </script>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
