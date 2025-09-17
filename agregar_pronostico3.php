<?php
require 'vendor/autoload.php'; // Asegúrate de incluir el autoload de Composer

use MathPHP\Statistics\Average;
use MathPHP\Statistics\Descriptive;

// Función para calcular la suavización exponencial
function calcularSuavizacionExponencial($ventas, $alpha) {
    $result = [];
    $previous = $ventas[0]; // Primer valor es la primera estimación

    // Guardamos el pronóstico inicial
    $result[] = $previous;

    foreach ($ventas as $venta) {
        $result[] = ($alpha * $venta) + ((1 - $alpha) * $previous);
        $previous = $result[count($result) - 1]; // Actualizamos el pronóstico anterior
    }

    return $result;
}

// Conectar a la base de datos
include 'php/db_connect.php';

// Obtener los datos del formulario
$anio = isset($_POST['anio']) ? intval($_POST['anio']) : 0;
$alpha = isset($_POST['alpha']) ? floatval($_POST['alpha']) : 0;

// Validar el valor de alpha
if ($alpha <= 0 || $alpha >= 1) {
    echo "El valor de alpha debe estar entre 0 y 1.";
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
    $ventas[$row['mes']] = floatval($row['cantidad_vendida']); // Asegúrate de que $row['cantidad_vendida'] sea float
}

// Cerrar la conexión
$stmt->close();
$conn->close();

// Asegurarse de tener datos para los meses con ventas (llenar con 0 donde no hay ventas)
$ventas_completas = [];
for ($mes = 1; $mes <= 12; $mes++) {
    $ventas_completas[$mes] = isset($ventas[$mes]) ? $ventas[$mes] : null; // Si no hay ventas, dejar como null
}

// Limitar el cálculo del pronóstico solo hasta el último mes con datos
$ultimo_mes_con_datos = 0;
foreach ($ventas_completas as $mes => $venta) {
    if ($venta !== null) {
        $ultimo_mes_con_datos = $mes;
    }
}

// Filtrar solo los meses con datos para el cálculo del pronóstico
$ventas_filtradas = array_slice($ventas_completas, 0, $ultimo_mes_con_datos);

// Calcular el pronóstico usando suavización exponencial solo para los meses con datos
$pronostico = calcularSuavizacionExponencial(array_values($ventas_filtradas), $alpha);

// Ajustar los resultados, no generar pronósticos para meses sin datos
$pronostico_completo = [];
for ($mes = 1; $mes <= 12; $mes++) {
    if ($mes <= $ultimo_mes_con_datos) {
        $pronostico_completo[$mes] = isset($pronostico[$mes - 1]) ? $pronostico[$mes - 1] : '-';
    } else {
        $pronostico_completo[$mes] = '-'; // No generar pronóstico para meses sin datos
    }
}

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pronóstico - Suavización Exponencial</title>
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
                    $demanda = isset($ventas_completas[$periodo]) && $ventas_completas[$periodo] !== null
                        ? $ventas_completas[$periodo]
                        : '-';
                    $pronosticoValor = isset($pronostico_completo[$periodo]) && is_numeric($pronostico_completo[$periodo])
                        ? number_format($pronostico_completo[$periodo], 2)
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
                label: 'Cantidad Vendida',
                data: <?php echo json_encode(array_values($ventas_completas)); ?>,
                borderColor: 'rgb(75, 192, 192)',
                fill: false
            },
            {
                label: 'Pronóstico',
                data: <?php echo json_encode(array_values($pronostico_completo)); ?>,
                borderColor: 'rgba(255, 99, 132, 0.2)',
                fill: false
            }
        ]
    };
    const config = {
        type: 'line',
        data: data,
        options: {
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
                        text: 'Cantidad Vendida'
                    }
                }
            }
        }
    };
    new Chart(ctx, config);
    </script>
    
    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
