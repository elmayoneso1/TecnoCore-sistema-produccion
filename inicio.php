<?php
session_start(); // Inicia la sesión

// Conectar a la base de datos
include 'php/db_connect.php';

// Verificar si se ha enviado el formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre_usuario = $_POST['nombre_usuario'];
    $contraseña = $_POST['contraseña'];

    // Preparar y ejecutar la consulta
    $query = "SELECT * FROM usuarios WHERE nombre_usuario = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('s', $nombre_usuario);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $usuario = $result->fetch_assoc();
        // Aquí puedes añadir lógica para verificar la contraseña
        if ($contraseña === $usuario['contraseña']) { // Reemplazar esta comparación con hash en producción
            $_SESSION['usuario'] = $usuario['nombre_usuario'];
            header("Location: acceso.php"); // Redirigir a la página principal después del inicio de sesión
            exit();
        } else {
            $error = "Contraseña incorrecta";
        }
    } else {
        $error = "Nombre de usuario no registrado";
    }

    $stmt->close();
}

$conn->close();
?>

<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Inicio de Sesión</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.min.css">
  <link rel="stylesheet" href="css/inicio.css">
</head>
<body>

  <div class="container">
    <div class="row justify-content-center align-items-center min-vh-100">
      <div class="col-md-4">
        <div class="login-box">
          <h2>Iniciar Sesión</h2>
          <form method="post" action="sistema.html">
            <div class="mb-3">
              <label for="nombre_usuario" class="form-label">Nombre de usuario</label>
              <input type="text" class="form-control" id="nombre_usuario" name="nombre_usuario" placeholder="Nombre de usuario" required>
            </div>
            <div class="mb-3">
              <label for="contraseña" class="form-label">Contraseña</label>
              <input type="password" class="form-control" id="contraseña" name="contraseña" placeholder="Contraseña" required>
            </div>
            <?php if (isset($error)): ?>
                <div class="alert alert-danger" role="alert">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>
            <button type="submit" class="btn btn-primary w-100">Iniciar Sesión</button>
          </form>
        </div>
      </div>
    </div>
  </div>
<style>
  body{
    background-image: url('images/pc.jpg');
  }
  
</style>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/js/bootstrap.bundle.min.js"></script>
</body>
</html>
