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
    $costoSubcontratacion = floatval($_POST['costo_subcontratacion']);
    $añoSeleccionado = intval($_POST['año']); // Obtener el año seleccionado

    // Obtener datos de la base de datos filtrando por año
    $query = "SELECT año, mes, demanda_prevista, inventario_inicial, dias_laborables, tasa_produccion, nro_trabajadores, unidades_subcontratadas 
              FROM subcontratacion WHERE año = ?"; // Filtrar por año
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
            $rompimientoStock = 0; // Se establece a 0 según lo solicitado
            $unidadesSubcontratadas = intval($row['unidades_subcontratadas']);

            // Calcular horas disponibles
            $horasDisponibles = $diasLaborables * $horasQueDuraTurno;

            // Cálculos
            $produccion = $horasDisponibles * $tasaProduccion * $nroTrabajadores;
            $produccionReal = $produccion + $unidadesSubcontratadas; // Producción real incluye subcontratación
            $inventarioFinal = $produccionReal + $inventarioInicial - $demandaPrevista;
            $costoHorasNormales = $costoHoraNormal * $horasDisponibles * $nroTrabajadores;
            $costoMaterial = 100 * $produccionReal; // Suponiendo un costo fijo por unidad producida
            $costoAlmacenamiento = $costoMantenimientoInventario * $inventarioFinal;
            $costoRompimientoStock = $agotamientoReservas * $rompimientoStock; // Costo rompimiento de stock en 0
            $costoSubcontratacionTotal = $costoSubcontratacion * $unidadesSubcontratadas; // Cálculo de costo de subcontratación
            $costoTotal = $costoHorasNormales + $costoMaterial + $costoAlmacenamiento + $costoRompimientoStock + $costoSubcontratacionTotal;
            
            // Acumular el costo total
            $costoTotalAcumulado += $costoTotal;

            // Almacenar resultados para mostrar en la tabla
            $resultados[] = [
                'mes' => $row['mes'],
                'demandaPrevista' => number_format($demandaPrevista, 0, ',', '.'),
                'diasLaborables' => number_format($diasLaborables, 0, ',', '.'),
                'horasDisponibles' => number_format($horasDisponibles, 0, ',', '.'),
                'inventarioInicial' => number_format($inventarioInicial, 0, ',', '.'),
                'produccion' => number_format($produccion, 0, ',', '.'),
                'produccionReal' => number_format($produccionReal, 0, ',', '.'),
                'tasaProduccion' => number_format($tasaProduccion, 2, ',', '.'),
                'nroTrabajadores' => number_format($nroTrabajadores, 0, ',', '.'),
                'inventarioFinal' => number_format($inventarioFinal, 0, ',', '.'),
                'unidadesSubcontratadas' => number_format($unidadesSubcontratadas, 0, ',', '.'),
                'rompimientoStock' => number_format($rompimientoStock, 0, ',', '.'),
                'costoHorasNormales' => number_format($costoHorasNormales, 2, ',', '.'),
                'costoMaterial' => number_format($costoMaterial, 2, ',', '.'),
                'costoAlmacenamiento' => number_format($costoAlmacenamiento, 2, ',', '.'),
                'costoSubcontratacion' => number_format($costoSubcontratacionTotal, 2, ',', '.'),
                'costoTotal' => number_format($costoTotal, 2, ',', '.'),
            ];
            
        }
        // Guardar costo total acumulado y nombre del plan en la base de datos
        $nombrePlan = "Plan B - Subcontratación";
        $insertQuery = "INSERT INTO costos_acumulados (año, costo_total_acumulado, nombre_plan) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($insertQuery);
        $stmt->bind_param("ids", $añoSeleccionado, $costoTotalAcumulado, $nombrePlan);
        $stmt->execute();
        $stmt->close();
    }
}

// Obtener años disponibles para el selector
$yearsQuery = "SELECT DISTINCT año FROM subcontratacion ORDER BY año DESC";
$yearsResult = $conn->query($yearsQuery);
$years = $yearsResult->fetch_all(MYSQLI_ASSOC);
$conn->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subcontratación - Sistema de Inventario</title>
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
        <h1>Subcontratación</h1>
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
            <div class="mb-3">
                <label for="costo_subcontratacion" class="form-label">Costo de Subcontratación</label>
                <input type="number" class="form-control" name="costo_subcontratacion" step="0.01" required>
            </div>
            <button type="submit" class="btn btn-primary">Calcular</button>
        </form>

        <?php if ($_SERVER["REQUEST_METHOD"] == "POST" && !empty($resultados)): ?>
            <table class="table mt-4">
                <thead>
                    <tr>
                        <th>Mes</th>
                        <th>Demanda Prevista</th>
                        <th>Días Laborables</th>
                        <th>Horas Disponibles</th>
                        <th>Inventario Inicial</th>
                        <th>Producción</th>
                        <th>Producción Real</th>
                        <th>Tasa Producción</th>
                        <th>Nro Trabajadores</th>
                        <th>Inventario Final</th>
                        <th>Unidades Subcontratadas</th>
                        <th>Rompimiento Stock</th>
                        <th>Costo Horas Normales</th>
                        <th>Costo Material</th>
                        <th>Costo Almacenamiento</th>
                        <th>Costo Subcontratación</th>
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
                            <td><?php echo $resultado['produccionReal']; ?></td>
                            <td><?php echo $resultado['tasaProduccion']; ?></td>
                            <td><?php echo $resultado['nroTrabajadores']; ?></td>
                            <td><?php echo $resultado['inventarioFinal']; ?></td>
                            <td><?php echo $resultado['unidadesSubcontratadas']; ?></td>
                            <td><?php echo $resultado['rompimientoStock']; ?></td>
                            <td><?php echo $resultado['costoHorasNormales']; ?></td>
                            <td><?php echo $resultado['costoMaterial']; ?></td>
                            <td><?php echo $resultado['costoAlmacenamiento']; ?></td>
                            <td><?php echo $resultado['costoSubcontratacion']; ?></td>
                            <td><?php echo $resultado['costoTotal']; ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <div class="alert alert-success mt-4">
                <strong>Costo Total Acumulado: </strong> <?php echo number_format($costoTotalAcumulado, 2, ',', '.'); ?>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
