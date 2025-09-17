<?php
// Conectar a la base de datos
include 'php/db_connect.php';

// Manejar cálculo (puedes añadir más lógica aquí si es necesario)
$productos = [];
$resultados = [];
$nombreProducto = ""; // Variable para almacenar el nombre del producto

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $productoId = intval($_POST['producto']);
    
    // Obtener el nombre del producto usando su ID
    $nombreProductoQuery = "SELECT nombre FROM productos WHERE id = ?";
    $stmt = $conn->prepare($nombreProductoQuery);
    $stmt->bind_param('i', $productoId);
    $stmt->execute();
    $stmt->bind_result($nombreProducto);
    $stmt->fetch();
    $stmt->close();

    $turnos = intval($_POST['turnos']);
    $horasTurno = intval($_POST['horasTurno']);
    $capacidadHora = intval($_POST['capacidadHora']);
    $eficiencia = floatval($_POST['eficiencia']) / 100;

    // Cálculos sin depender de las máquinas
    $capacidadTeoricaSemanal = $turnos * $horasTurno * $capacidadHora * 7; // 7 días
    $capacidadEfectivaSemanal = $capacidadTeoricaSemanal * $eficiencia;

    // Almacenar resultados para mostrar en la tabla
    $resultados = [
        'productoId' => $productoId,
        'nombreProducto' => $nombreProducto,
        'turnos' => $turnos,
        'horasTurno' => $horasTurno,
        'capacidadHora' => $capacidadHora,
        'eficiencia' => $eficiencia * 100, // convertir de nuevo a porcentaje
        'capacidadTeorica' => $capacidadTeoricaSemanal,
        'capacidadEfectiva' => $capacidadEfectivaSemanal,
    ];
}

// Obtener productos de la base de datos
$query = "SELECT id, nombre FROM productos";
$stmt = $conn->prepare($query);
$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
    $productos[] = $row;
}

$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Capacidad de Producción - InventarioApp</title>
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
    <!-- Contenido de la página -->
    <div class="container" style="margin-top: 80px;">
        <h1 class="mt-4">Cálculo de Capacidad de Producción</h1>
        <form method="POST" id="capacidadForm">
            <div class="mb-3">
                <label for="producto" class="form-label">Producto:</label>
                <select class="form-select" id="producto" name="producto" required>
                    <option value="" disabled selected>Seleccione un producto</option>
                    <?php foreach ($productos as $producto): ?>
                        <option value="<?= $producto['id']; ?>"><?= $producto['nombre']; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="turnos" class="form-label">Número de Turnos:</label>
                <input type="number" class="form-control" id="turnos" name="turnos" required>
            </div>
            <div class="mb-3">
                <label for="horasTurno" class="form-label">Horas por Turno:</label>
                <input type="number" class="form-control" id="horasTurno" name="horasTurno" required>
            </div>
            <div class="mb-3">
                <label for="capacidadHora" class="form-label">Capacidad por Hora:</label>
                <input type="number" class="form-control" id="capacidadHora" name="capacidadHora" required>
            </div>
            <div class="mb-3">
                <label for="eficiencia" class="form-label">Eficiencia Esperada (%):</label>
                <input type="number" class="form-control" id="eficiencia" name="eficiencia" required>
            </div>
            <button type="submit" class="btn btn-primary">Calcular</button>
        </form>

        <?php if (!empty($resultados)): ?>
        <!-- Resultados -->
        <div id="resultados" class="mt-4">
            <h2>Resultados</h2>
            <div class="container">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th>Número de Turnos</th>
                            <th>Horas por Turno</th>
                            <th>Capacidad por Hora</th>
                            <th>Eficiencia (%)</th>
                            <th>Capacidad Teórica Semanal</th>
                            <th>Capacidad Efectiva Semanal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><?= htmlspecialchars($resultados['nombreProducto']); ?></td>
                            <td><?= htmlspecialchars($resultados['turnos']); ?></td>
                            <td><?= htmlspecialchars($resultados['horasTurno']); ?></td>
                            <td><?= htmlspecialchars($resultados['capacidadHora']); ?></td>
                            <td><?= htmlspecialchars($resultados['eficiencia']); ?></td>
                            <td><?= htmlspecialchars($resultados['capacidadTeorica']); ?></td>
                            <td><?= htmlspecialchars($resultados['capacidadEfectiva']); ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Gráficos de capacidad -->
            <h3>Gráficos de Capacidad</h3>
            <canvas id="capacidadChart" width="400" height="200"></canvas>
            <script>
                const ctx = document.getElementById('capacidadChart').getContext('2d');
                const capacidadTeorica = <?= json_encode($resultados['capacidadTeorica']); ?>;
                const capacidadEfectiva = <?= json_encode($resultados['capacidadEfectiva']); ?>;

                const capacidadChart = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: ['Capacidad Teórica', 'Capacidad Efectiva'],
                        datasets: [{
                            label: 'Capacidad (Unidades)',
                            data: [capacidadTeorica, capacidadEfectiva],
                            backgroundColor: [
                                'rgba(54, 162, 235, 0.6)', // color para capacidad teórica
                                'rgba(255, 99, 132, 0.6)'  // color para capacidad efectiva
                            ],
                            borderColor: [
                                'rgba(54, 162, 235, 1)', // borde para capacidad teórica
                                'rgba(255, 99, 132, 1)'  // borde para capacidad efectiva
                            ],
                            borderWidth: 1
                        }]
                    },
                    options: {
                        scales: {
                            y: {
                                beginAtZero: true,
                                title: {
                                    display: true,
                                    text: 'Capacidad (Unidades)'
                                }
                            }
                        },
                        responsive: true,
                        plugins: {
                            legend: {
                                display: true,
                                position: 'top'
                            },
                            title: {
                                display: true,
                                text: 'Comparación de Capacidad Teórica y Efectiva'
                            }
                        }
                    }
                });
            </script>
        </div>
        <?php endif; ?>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.10.2/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
</body>
</html>
