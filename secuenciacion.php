<?php
// Conectar a la base de datos
include 'php/db_connect.php';

// Manejar la adición de trabajos
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['nombre'])) {
    $nombre = $_POST['nombre'];
    $tiempoProcesamiento = intval($_POST['tiempo_procesamiento']);
    $fechaEntrega = intval($_POST['fecha_entrega']);

    // Insertar el nuevo trabajo en la base de datos
    $query = "INSERT INTO secuenciacion (nombre, tiempo_procesamiento, fecha_entrega) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("sii", $nombre, $tiempoProcesamiento, $fechaEntrega);
    $stmt->execute();
    $stmt->close();
}

// Limpiar datos si se hace clic en el botón "Limpiar Datos"
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['limpiar_datos'])) {
    $query = "DELETE FROM secuenciacion";
    $conn->query($query);
}

// Obtener trabajos existentes para mostrar en la tabla
$query = "SELECT * FROM secuenciacion";
$result = $conn->query($query);
$trabajos = $result->fetch_all(MYSQLI_ASSOC);

// Función para calcular el tiempo de retraso
function calcularRetraso($trabajosOrdenados) {
    $tiempoRetrasoMinimo = 0;
    $tiempoAcumulado = 0;
    foreach ($trabajosOrdenados as $trabajo) {
        $tiempoAcumulado += $trabajo['tiempo_procesamiento'];
        if ($tiempoAcumulado > $trabajo['fecha_entrega']) {
            $tiempoRetrasoMinimo += $tiempoAcumulado - $trabajo['fecha_entrega'];
        }
    }
    return $tiempoRetrasoMinimo;
}

// Lógica para comparar todos los métodos de secuenciación
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['comparar'])) {
    // Métodos de secuenciación
    $metodos = ['FCFS', 'SPT', 'LPT', 'EDD', 'IndiceCritico'];
    $resultados = [];

    foreach ($metodos as $metodo) {
        $trabajosOrdenados = $trabajos;

        switch ($metodo) {
            case 'FCFS':
                // FCFS: Ordenar por llegada (sin cambios)
                break;

            case 'SPT':
                // SPT: Ordenar por tiempo de procesamiento (más corto primero)
                usort($trabajosOrdenados, function ($a, $b) {
                    return $a['tiempo_procesamiento'] - $b['tiempo_procesamiento'];
                });
                break;

            case 'LPT':
                // LPT: Ordenar por tiempo de procesamiento (más largo primero)
                usort($trabajosOrdenados, function ($a, $b) {
                    return $b['tiempo_procesamiento'] - $a['tiempo_procesamiento'];
                });
                break;

            case 'EDD':
                // EDD: Ordenar por fecha de entrega
                usort($trabajosOrdenados, function ($a, $b) {
                    return $a['fecha_entrega'] - $b['fecha_entrega'];
                });
                break;

            case 'IndiceCritico':
                // Índice crítico: Calcular y ordenar por índice
                foreach ($trabajosOrdenados as &$trabajo) {
                    $trabajo['indice_critico'] = ($trabajo['fecha_entrega'] - time()) / $trabajo['tiempo_procesamiento'];
                }
                usort($trabajosOrdenados, function ($a, $b) {
                    return $b['indice_critico'] - $a['indice_critico'];
                });
                break;
        }

        // Calcular tiempo de retraso para este método
        $tiempoRetraso = calcularRetraso($trabajosOrdenados);
        $resultados[$metodo] = $tiempoRetraso;
    }

    // Encontrar el método con el menor tiempo de retraso
    asort($resultados);
    $mejorMetodo = key($resultados); // Método con el menor retraso
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secuenciación de Trabajos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/tablas.css">
    <style>
        .metodo-cuadro {
            border: 1px solid #ccc;
            padding: 15px;
            margin-bottom: 15px;
            border-radius: 8px;
        }
        .mejor-metodo {
            border-color: green;
            background-color: #e0ffe0;
            font-weight: bold;
        }
    </style>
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

    <div class="container" style="margin-top: 100px;">
        <h1>Secuenciación de Trabajos</h1>
        <form method="POST">
            <div class="mb-3">
                <label for="nombre" class="form-label">Nombre del Trabajo</label>
                <input type="text" class="form-control" name="nombre" required>
            </div>
            <div class="mb-3">
                <label for="tiempo_procesamiento" class="form-label">Tiempo de Procesamiento (días)</label>
                <input type="number" class="form-control" name="tiempo_procesamiento" required>
            </div>
            <div class="mb-3">
                <label for="fecha_entrega" class="form-label">Fecha de Entrega (días)</label>
                <input type="number" class="form-control" name="fecha_entrega" required>
            </div>
            <button type="submit" class="btn btn-primary">Agregar Trabajo</button>
        </form>

        <form method="POST" class="mt-4">
            <div class="mb-3">
                <label for="metodo" class="form-label">Selecciona el Método de Secuenciación</label>
                <select name="metodo" class="form-select" required>
                    <option value="FCFS">FCFS (First Come First Served)</option>
                    <option value="SPT">SPT (Shortest Processing Time)</option>
                    <option value="LPT">LPT (Longest Processing Time)</option>
                    <option value="EDD">EDD (Earliest Due Date)</option>
                    <option value="IndiceCritico">Índice Crítico</option>
                </select>
            </div>
            <button type="submit" name="calcular" class="btn btn-success">Calcular</button>
        </form>

        <form method="POST" class="mt-4">
            <button type="submit" name="comparar" class="btn btn-warning">Comparar Métodos</button>
        </form>

        <form method="POST" class="mt-4">
            <button type="submit" name="limpiar_datos" class="btn btn-danger">Limpiar Datos</button>
        </form>

        <div class="mt-4">
            <h3>Trabajos Registrados</h3>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Tiempo de Procesamiento</th>
                        <th>Fecha de Entrega</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($trabajos as $trabajo): ?>
                    <tr>
                        <td><?= $trabajo['nombre'] ?></td>
                        <td><?= $trabajo['tiempo_procesamiento'] ?></td>
                        <td><?= $trabajo['fecha_entrega'] ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <?php if (isset($resultados)): ?>
        <div class="metodo-cuadro">
            <h3>Resultados de la Comparación</h3>
            <?php foreach ($resultados as $metodo => $retraso): ?>
            <p><?= $metodo ?>: <?= $retraso ?> días de retraso</p>
            <?php endforeach; ?>
            <h4 class="mejor-metodo">Mejor Método: <?= $mejorMetodo ?> con <?= current($resultados) ?> días de retraso</h4>
        </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
