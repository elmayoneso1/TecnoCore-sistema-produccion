<span style="font-family: verdana, geneva, sans-serif;"><!DOCTYPE html>
    <html lang="en">
      <head>
        <title>Registrar vintage aura</title>
        <link rel="stylesheet" href="css/register.css" />
        <link
          href="https://fonts.googleapis.com/css2?family=Roboto:wght@300&display=swap"
          rel="stylesheet"
        />
      </head>
      <body>
        <div class="signup-box ">
          <h1>Registrate</h1>
          <form action="php/registro_usuario_be.php" method="POST">
            <label>Nombre</label>
            <input type="text" placeholder="" name="nombre_completo" />
            <label>Correo electronico</label>
            <input type="text" placeholder="" name="correo"/>
            <label>Nombre de usuario</label>
            <input type="text" placeholder="" name="usuario"/>
            <label>Contraseña</label>
            <input type="password" placeholder="" name="contrasena"/>
            <button>Registrarse</button>
          </form>
        </div>
        <p class="para-2">
          Ya tienes una cuenta? <a href="login.html">Inicia sesion</a>
        </p>
      </body>
    </html></span>