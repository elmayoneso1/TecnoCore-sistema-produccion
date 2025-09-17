<?php
// Conectar a la base de datos
include 'php/db_connect.php';

$planes = [];
$mejorPlan = null;

if (isset($_POST['comparar_planes'])) {
    // Obtener los planes existentes en la base de datos
    $query = "SELECT * FROM costos_acumulados ORDER BY costo_total_acumulado ASC";
    $result = $conn->query($query);

    if ($result->num_rows > 0) {
        $planes = $result->fetch_all(MYSQLI_ASSOC);
        $mejorPlan = $planes[0]; // El mejor plan es el que tiene el menor costo total acumulado
    }
}

// Limpiar los datos de la tabla cuando se presiona el botón de limpiar
if (isset($_POST['limpiar_datos'])) {
    $clearQuery = "DELETE FROM costos_acumulados";
    $conn->query($clearQuery);
    // Recargar la página para reflejar los cambios
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Planificación Agregada</title>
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

<div class="container" style="margin-top: 100px;">
    <h1 class="text-center">Planificación Agregada</h1>
    <div class="d-flex justify-content-center mt-4">
        <a href="planificacion.php" class="btn btn-primary mx-2">Variación de Inventario</a>
        <a href="subcontratacion.php" class="btn btn-secondary mx-2">Subcontratación</a>
        <a href="tiempo_extra.php" class="btn btn-success mx-2">Tiempo Extra</a>
    </div>

    <div class="mt-5">
        <form method="POST" class="text-center">
            <button type="submit" name="comparar_planes" class="btn btn-info">Comparar Planes Existentes</button>
        </form>
    </div>

    <div class="mt-5">
        <!-- Botón para limpiar los datos -->
        <form method="POST" class="text-center">
            <button type="submit" name="limpiar_datos" class="btn btn-danger">Limpiar Datos</button>
        </form>
    </div>

    <?php if (!empty($planes)): ?>
        <div class="mt-5">
            <h2 class="text-center">Planes Existentes</h2>
            <table class="table table-bordered mt-4">
                <thead>
                    <tr>
                        <th>Año</th>
                        <th>Nombre del Plan</th>
                        <th>Costo Total Acumulado</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($planes as $plan): ?>
                        <tr class="<?php echo $plan === $mejorPlan ? 'table-success' : ''; ?>">
                            <td><?php echo $plan['año']; ?></td>
                            <td><?php echo $plan['nombre_plan']; ?></td>
                            <td><?php echo number_format($plan['costo_total_acumulado'], 2, ',', '.'); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <p class="mt-3 text-center">
                <strong>Mejor Plan:</strong> 
                <?php echo $mejorPlan['nombre_plan']; ?> 
                con un costo total acumulado de 
                <?php echo number_format($mejorPlan['costo_total_acumulado'], 2, ',', '.'); ?>
            </p>
        </div>
    <?php elseif (isset($_POST['comparar_planes'])): ?>
        <div class="mt-5">
            <p class="text-center text-danger">No hay planes registrados en la base de datos.</p>
        </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
