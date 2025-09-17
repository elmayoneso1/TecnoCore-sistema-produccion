<?php
require 'vendor/autoload.php'; // Asegúrate de incluir el autoload de Composer

use MathPHP\Statistics\Average;
use MathPHP\Statistics\Descriptive;

function calcularPromedioMovilPonderado($ventas, $weights) {
    $n = count($weights);
    $result = [];

    // Solo calcular cuando hay suficientes datos
    for ($i = $n; $i <= count($ventas); $i++) {
        $periods = array_slice($ventas, $i - $n, $n);
        $weighted_sum = 0;
        $weight_sum = 0;

        foreach ($periods as $key => $value) {
            $weight = $weights[$key];
            $weighted_sum += $value * $weight;
            $weight_sum += $weight;
        }

        if ($weight_sum > 0) {
            $result[$i] = $weighted_sum / $weight_sum;
        } else {
            $result[$i] = '-';
        }
    }

    // Completar los datos de pronóstico para los períodos sin datos
    $all_periods = array_keys($ventas);
    foreach ($all_periods as $periodo) {
        if (!isset($result[$periodo])) {
            $result[$periodo] = '-';
        }
    }

    return $result;
}

// Conectar a la base de datos
include 'php/db_connect.php';

// Obtener los datos del formulario
$anio = isset($_POST['anio']) ? intval($_POST['anio']) : 0;
$num_periodos = isset($_POST['periodos']) ? intval($_POST['periodos']) : 0;
$pesos = isset($_POST['pesos']) ? array_map('intval', explode(',', $_POST['pesos'])) : [];

// Validar que el número de períodos coincida con la cantidad de pesos
if (count($pesos) !== $num_periodos) {
    echo "La cantidad de pesos no coincide con el número de períodos.";
    exit;
}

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

// Calcular el pronóstico usando promedio móvil ponderado
$pronostico = calcularPromedioMovilPonderado($ventas, $pesos);

// Rellenar los datos de ventas y pronóstico para los meses sin datos
$ventas_data = array_replace(array_fill(1, 12, '-'), $ventas);
$pronostico_data = array_replace(array_fill(1, 12, '-'), $pronostico);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pronóstico - Promedio Móvil Ponderado</title>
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
                foreach (range(1, 12) as $periodo) {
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
                borderColor: 'rgba(255, 99, 132, 1)',
                backgroundColor: 'rgba(255, 99, 132, 0.2)',
                fill: false
            }
        ]
    };
    const myChart = new Chart(ctx, {
        type: 'line',
        data: data,
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'top',
                },
                tooltip: {
                    callbacks: {
                        label: function(tooltipItem) {
                            return tooltipItem.dataset.label + ': ' + tooltipItem.raw;
                        }
                    }
                }
            },
            scales: {
                x: {
                    title: {
                        display: true,
                        text: 'Mes'
                    }
                },
                y: {
                    title: {
                        display: true,
                        text: 'Valor'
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
