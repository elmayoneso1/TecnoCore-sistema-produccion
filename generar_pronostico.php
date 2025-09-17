<?php
// Conectar a la base de datos
include 'php/db_connect.php';

// Obtener los datos del formulario
$anio = isset($_POST['anio']) ? intval($_POST['anio']) : 0;
$num_periodos = isset($_POST['num_periodos']) ? intval($_POST['num_periodos']) : 3;

// Obtener las ventas del año seleccionado
$query = "SELECT MONTH(fecha) AS mes, SUM(cantidad_vendida) AS cantidad_vendida 
          FROM ventas 
          WHERE YEAR(fecha) = ? 
          GROUP BY MONTH(fecha)
          ORDER BY mes ASC";
$stmt = $conn->prepare($query);
$stmt->bind_param('i', $anio);
$stmt->execute();
$result = $stmt->get_result();

$ventas = [];
while ($row = $result->fetch_assoc()) {
    $ventas[$row['mes']] = $row['cantidad_vendida'];
}

// Cerrar la conexión
$stmt->close();
$conn->close();

// Calcular el pronóstico usando promedio móvil
$all_periods = range(1, 12); // Suponiendo que queremos pronosticar hasta 12 meses
$pronostico = [];

// Validar si hay suficientes datos para calcular el promedio móvil
if (count($ventas) >= $num_periodos) {
    for ($i = $num_periodos; $i <= 12; $i++) {
        $periodos = array_slice($ventas, $i - $num_periodos, $num_periodos, true);
        if (count($periodos) === $num_periodos) {
            $promedio = array_sum($periodos) / count($periodos);
            $pronostico[$i] = $promedio;
        } else {
            $pronostico[$i] = '-';
        }
    }
} else {
    // Si no hay suficientes datos, llenar la tabla con '-'
    $pronostico = array_fill(1, 12, '-');
}

// Rellenar los datos de ventas y pronóstico para los meses sin datos
$ventas_data = array_replace(array_fill(1, 12, '-'), $ventas);
$pronostico_data = array_replace(array_fill(1, 12, '-'), $pronostico);
?>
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
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
        <h1>Pronóstico del Año <?php echo $anio; ?></h1>
        <table class="table">
            <thead>
                <tr>
                    <th>MES</th>
                    <th>DEMANDA</th>
                    <th>PRONÓSTICO</th>
                </tr>
            </thead>
            <tbody>
                <?php
                foreach ($all_periods as $periodo) {
                    $demanda = isset($ventas[$periodo]) ? $ventas[$periodo] : '-';
                    $pronosticoValor = isset($pronostico[$periodo]) && is_numeric($pronostico[$periodo])
                        ? number_format($pronostico[$periodo], 2)
                        : '-';
                    echo "<tr>
                            <td>$periodo</td>
                            <td>$demanda</td>
                            <td>$pronosticoValor</td>
                          </tr>";
                }
                ?>
            </tbody>
        </table>
        
        <!-- Canvas para el gráfico -->
        <canvas id="myChart"></canvas>
    </div>

    <!-- Script para el gráfico -->
    <script>
    const ctx = document.getElementById('myChart').getContext('2d');
    const labels = <?php echo json_encode(range(1, 12)); ?>;
    const data = {
        labels: labels,
        datasets: [
            {
                label: 'Demanda',
                data: <?php echo json_encode(array_values($ventas_data)); ?>,
                borderColor: 'rgba(75, 192, 192, 1)',
                backgroundColor: 'rgba(75, 192, 192, 0.2)',
                fill: false
            },
            {
                label: 'Pronóstico',
                data: <?php echo json_encode(array_values($pronostico_data)); ?>,
                borderColor: 'rgba(153, 102, 255, 1)',
                backgroundColor: 'rgba(153, 102, 255, 0.2)',
                fill: false
            }
        ]
    };

    new Chart(ctx, {
        type: 'line',
        data: data,
        options: {
            responsive: true,
            scales: {
                x: {
                    title: {
                        display: true,
                        text: 'Meses'
                    }
                },
                y: {
                    title: {
                        display: true,
                        text: 'Cantidad'
                    }
                }
            }
        }
    });
    </script>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
