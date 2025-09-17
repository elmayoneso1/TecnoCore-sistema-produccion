<?php
// Conectar a la base de datos
include 'php/db_connect.php';

// Manejar cálculo
$resultados = [];
$nombreProducto = ""; // Variable para almacenar el nombre del producto
$costoTotalAcumulado = 0; // Variable para acumular el costo total

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Obtener datos del formulario
    $horasQueDuraTurno = intval($_POST['horas_que_dura_turno']);
    $costoHoraNormal = floatval($_POST['costo_hora_normal']);
    $costoMantenimientoInventario = floatval($_POST['costo_mantenimiento_inventario']);
    $agotamientoReservas = floatval($_POST['agotamiento_reservas']);
    $añoSeleccionado = intval($_POST['año']); // Obtener el año seleccionado

    // Obtener datos de la base de datos filtrando por año
    $query = "SELECT año, mes, demanda_prevista, inventario_inicial, dias_laborables, 
              horas_trabajo_dia, tasa_produccion, nro_trabajadores, rompimiento_stock 
              FROM planificacion_agregada WHERE año = ?"; // Filtrar por año
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $añoSeleccionado);
    $stmt->execute();
    $result = $stmt->get_result();
    $data = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();

    // Cálculos usando datos de la base de datos
    if (!empty($data)) {
        foreach ($data as $row) {
            $demandaPrevista = intval($row['demanda_prevista']);
            $inventarioInicial = intval($row['inventario_inicial']);
            $diasLaborables = intval($row['dias_laborables']);
            $tasaProduccion = floatval($row['tasa_produccion']);
            $nroTrabajadores = intval($row['nro_trabajadores']);
            $rompimientoStock = intval($row['rompimiento_stock']);

            // Calcular horas disponibles
            $horasDisponibles = $diasLaborables * $horasQueDuraTurno;

            // Cálculos
            $produccion = $horasDisponibles * $tasaProduccion * $nroTrabajadores;
            $inventarioFinal = $produccion + $inventarioInicial - $demandaPrevista;
            $costoHorasNormales = $costoHoraNormal * $horasDisponibles * $nroTrabajadores;
            $costoMaterial = 100 * $produccion; // Suponiendo un costo fijo por unidad producida
            $costoAlmacenamiento = $costoMantenimientoInventario * $inventarioFinal;
            $costoRompimientoStock = $agotamientoReservas * $rompimientoStock; // Suponiendo que se considera solo si hay rompimiento
            $costoTotal = $costoHorasNormales + $costoMaterial + $costoAlmacenamiento + $costoRompimientoStock;

            $meses = [];
$producciones = [];
foreach ($resultados as $resultado) {
    $meses[] = $resultado['mes'];
    $producciones[] = $resultado['produccion'];
}
            
            // Acumular el costo total
            $costoTotalAcumulado += $costoTotal;

            // Almacenar resultados para mostrar en la tabla
            $resultados[] = [
                'mes' => $row['mes'],
                'demandaPrevista' => $demandaPrevista,
                'diasLaborables' => $diasLaborables,
                'horasDisponibles' => $horasDisponibles,
                'inventarioInicial' => $inventarioInicial,
                'produccion' => $produccion,
                'tasaProduccion' => $tasaProduccion,
                'nroTrabajadores' => $nroTrabajadores,
                'inventarioFinal' => $inventarioFinal,
                'rompimientoStock' => $rompimientoStock,
                'costoHorasNormales' => $costoHorasNormales,
                'costoMaterial' => $costoMaterial,
                'costoAlmacenamiento' => $costoAlmacenamiento,
                'costoRompimientoStock' => $costoRompimientoStock,
                'costoTotal' => $costoTotal,
            ];
        }
        // Guardar costo total acumulado en la base de datos
        $nombrePlan = "Plan A - Variacion de Inventario";
        $insertQuery = "INSERT INTO costos_acumulados (año, costo_total_acumulado, nombre_plan) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($insertQuery);
        $stmt->bind_param("ids", $añoSeleccionado, $costoTotalAcumulado, $nombrePlan);
        $stmt->execute();
        $stmt->close();
    }
}

// Obtener años disponibles para el selector
$yearsQuery = "SELECT DISTINCT año FROM planificacion_agregada ORDER BY año DESC";
$yearsResult = $conn->query($yearsQuery);
$years = $yearsResult->fetch_all(MYSQLI_ASSOC);
$conn->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Variacion de inventario</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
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

    <!-- Contenido de la página -->
    <div class="d-flex justify-content-center" style="margin-top: 100px;">
            <a href="planificacion.php" class="btn btn-primary mx-2">Variación de Inventario</a>
            <a href="subcontratacion.php" class="btn btn-secondary mx-2">Subcontratación</a>
            <a href="tiempo_extra.php" class="btn btn-success mx-2">Tiempo Extra</a>
            <a href="planificacion_inicio.php" class="btn btn-warning mx-2">Volver</a>
        </div>
    <div class="container" style="margin-top: 50px;">
        <h1>Variacion de inventario</h1>
        <form method="POST">
            <div class="mb-3">
                <label for="año" class="form-label">Seleccione el Año</label>
                <select class="form-select" name="año" required>
                    <?php foreach ($years as $year): ?>
                        <option value="<?php echo $year['año']; ?>"><?php echo $year['año']; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="horas_que_dura_turno" class="form-label">Horas que Dura un Turno</label>
                <input type="number" class="form-control" name="horas_que_dura_turno" required>
            </div>
            <div class="mb-3">
                <label for="costo_hora_normal" class="form-label">Costo de Horas Normales</label>
                <input type="number" class="form-control" name="costo_hora_normal" step="0.01" required>
            </div>
            <div class="mb-3">
                <label for="costo_mantenimiento_inventario" class="form-label">Costo de Mantenimiento de Inventario</label>
                <input type="number" class="form-control" name="costo_mantenimiento_inventario" step="0.01" required>
            </div>
            <div class="mb-3">
                <label for="agotamiento_reservas" class="form-label">Agotamiento de Reservas</label>
                <input type="number" class="form-control" name="agotamiento_reservas" step="0.01" required>
            </div>
            <button type="submit" class="btn btn-primary">Calcular</button>
        </form>

        <?php if (!empty($resultados)): ?>
        <h2 class="mt-4">Resultados</h2>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Mes</th>
                    <th>Demanda Prevista</th>
                    <th>Días Laborables</th>
                    <th>Horas Disponibles</th>
                    <th>Inventario Inicial</th>
                    
                    <th>Producción</th>
                    <th>Tasa de Producción</th>
                    <th>Número de Trabajadores</th>
                    <th>Inventario Final</th>
                    <th>Rompimiento de Stock</th>
                    <th>Costo de Horas Normales</th>
                    <th>Costo de Material</th>
                    <th>Costo de Almacenamiento</th>
                    <th>Costo de Rompimiento de Stock</th>
                    <th>Costo Total</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($resultados as $resultado): ?>
                <tr>
                    <td><?php echo $resultado['mes']; ?></td>
                    <td><?php echo $resultado['demandaPrevista']; ?></td>
                    <td><?php echo $resultado['diasLaborables']; ?></td>
                    <td><?php echo $resultado['horasDisponibles']; ?></td>
                    <td><?php echo $resultado['inventarioInicial']; ?></td>
                    <td><?php echo $resultado['produccion']; ?></td>
                    <td><?php echo $resultado['tasaProduccion']; ?></td>
                    <td><?php echo $resultado['nroTrabajadores']; ?></td>
                    <td><?php echo $resultado['inventarioFinal']; ?></td>
                    <td><?php echo $resultado['rompimientoStock']; ?></td>
                    <td><?php echo number_format($resultado['costoHorasNormales'], 2); ?></td>
                    <td><?php echo number_format($resultado['costoMaterial'], 2); ?></td>
                    <td><?php echo number_format($resultado['costoAlmacenamiento'], 2); ?></td>
                    <td><?php echo number_format($resultado['costoRompimientoStock'], 2); ?></td>
                    <td><?php echo number_format($resultado['costoTotal'], 2); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <div class="alert alert-success mt-4">
                <strong>Costo Total Acumulado: </strong> <?php echo number_format($costoTotalAcumulado, 2, ',', '.'); ?>
            </div>
        <?php endif; ?>
        
    </div>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
</body>
</html>