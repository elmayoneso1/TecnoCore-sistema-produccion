<?php
// Conectar a la base de datos
include 'php/db_connect.php';

// Verificar si se ha enviado una solicitud de eliminación
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $deleteQuery = "DELETE FROM productos WHERE id = ?";
    $stmt = $conn->prepare($deleteQuery);
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $stmt->close();
    header("Location: productos.php");
    exit();
}

// Verificar si se ha enviado una solicitud de actualización
if (isset($_POST['update'])) {
    $id = intval($_POST['id']);
    $nombre = $_POST['nombre'];
    $categoria = $_POST['categoria'];
    $codigo = $_POST['codigo'];
    $stock = intval($_POST['stock']);
    $precioVenta = intval($_POST['precioVenta']);
    $descripcion = $_POST['descripcion'];

    $updateQuery = "UPDATE productos SET nombre = ?, categoria = ?, codigo = ?, stock = ?, precioVenta = ?, descripcion = ? WHERE id = ?";
    $stmt = $conn->prepare($updateQuery);
    $stmt->bind_param('sssisi', $nombre, $categoria, $codigo, $stock, $precioVenta, $descripcion, $id);
    $stmt->execute();
    $stmt->close();
    header("Location: productos.php");
    exit();
}

// Manejar búsqueda
$searchQuery = "";
if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search = '%' . $conn->real_escape_string($_GET['search']) . '%';
    $searchQuery = " WHERE nombre LIKE ? OR categoria LIKE ? OR codigo LIKE ? OR descripcion LIKE ?";
}

// Obtener productos de la base de datos
$query = "SELECT * FROM productos" . $searchQuery;
$stmt = $conn->prepare($query);

if ($searchQuery) {
    $stmt->bind_param('ssss', $search, $search, $search, $search);
}

$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Productos - Sistema de Inventario</title>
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
    <div id="content">
      <h1>Productos</h1>
      <form method="get" action="" class="mb-3">
        <input type="text" name="search" placeholder="Buscar productos" class="form-control" value="<?php echo htmlspecialchars(isset($_GET['search']) ? $_GET['search'] : ''); ?>" />
      </form>
      <button class="btn btn-primary btn-lg mb-3" onclick="window.location.href='agregar_producto.php'">Agregar</button>

      <!-- Tabla de productos -->
      <div class="container">
        <table class="table table-bordered table-striped">
          <thead>
            <tr>
              <th>Opciones</th>
              <th>Nombre</th>
              <th>Categoría</th>
              <th>Código</th>
              <th>Stock</th>
              <th>Precio de venta</th>
              <th>Descripción</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($result->num_rows > 0): ?>
              <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                  <td>
                    <a href="#" class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editModal" data-id="<?php echo $row['id']; ?>" data-nombre="<?php echo htmlspecialchars($row['nombre']); ?>" data-categoria="<?php echo htmlspecialchars($row['categoria']); ?>" data-codigo="<?php echo htmlspecialchars($row['codigo']); ?>" data-stock="<?php echo htmlspecialchars($row['stock']); ?>" data-descripcion="<?php echo htmlspecialchars($row['descripcion']); ?>">Editar</a>
                    <a href="productos.php?delete=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Estás seguro de que deseas eliminar este producto?');">Eliminar</a>
                  </td>
                  <td><?php echo htmlspecialchars($row['nombre']); ?></td>
                  <td><?php echo htmlspecialchars($row['categoria']); ?></td>
                  <td><?php echo htmlspecialchars($row['codigo']); ?></td>
                  <td><?php echo htmlspecialchars($row['stock']); ?></td>
                  <td><?php echo htmlspecialchars($row['precioVenta']); ?></td>
                  <td><?php echo htmlspecialchars($row['descripcion']); ?></td>
                </tr>
              <?php endwhile; ?>
            <?php else: ?>
              <tr>
                <td colspan="6">No hay productos para mostrar</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Modal para editar producto -->
    <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="editModalLabel">Editar Producto</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <form method="post" action="">
            <div class="modal-body">
              <input type="hidden" name="id" id="productId">
              <div class="mb-3">
                <label for="productName" class="form-label">Nombre</label>
                <input type="text" class="form-control" id="productName" name="nombre" required>
              </div>
              <div class="mb-3">
                <label for="productCategory" class="form-label">Categoría</label>
                <input type="text" class="form-control" id="productCategory" name="categoria" required>
              </div>
              <div class="mb-3">
                <label for="productCode" class="form-label">Código</label>
                <input type="text" class="form-control" id="productCode" name="codigo" required>
              </div>
              <div class="mb-3">
                <label for="productStock" class="form-label">Stock</label>
                <input type="number" class="form-control" id="productStock" name="stock" required>
              </div>
              <div class="mb-3">
                <label for="productStock" class="form-label">Precio de venta</label>
                <input type="number" class="form-control" id="productprecioVenta" name="precioVenta" required>
              </div>
              <div class="mb-3">
                <label for="productDescription" class="form-label">Descripción</label>
                <textarea class="form-control" id="productDescription" name="descripcion" rows="3" required></textarea>
              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
              <button type="submit" name="update" class="btn btn-primary">Actualizar</button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- Bootstrap JS y dependencias (Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
      // Script para rellenar el modal con los datos del producto
      var editModal = document.getElementById('editModal');
      editModal.addEventListener('show.bs.modal', function (event) {
        var button = event.relatedTarget; // Botón que activó el modal
        var id = button.getAttribute('data-id');
        var nombre = button.getAttribute('data-nombre');
        var categoria = button.getAttribute('data-categoria');
        var codigo = button.getAttribute('data-codigo');
        var stock = button.getAttribute('data-stock');
        var precioVenta = button.getAttribute('data-precioVenta');
        var descripcion = button.getAttribute('data-descripcion');

        var modal = editModal.querySelector('form');
        modal.querySelector('#productId').value = id;
        modal.querySelector('#productName').value = nombre;
        modal.querySelector('#productCategory').value = categoria;
        modal.querySelector('#productCode').value = codigo;
        modal.querySelector('#productStock').value = stock;
        modal.querySelector('#productprecioVenta').value = precioVenta;
        modal.querySelector('#productDescription').value = descripcion;
      });
    </script>
</body>
</html>

<?php
// Cerrar conexión
$conn->close();
?>
