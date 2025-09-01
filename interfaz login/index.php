<?php
session_start();

// Conexión
$host = "localhost";
$user = "root";
$pass = "";
$db   = "observador de precios";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) die("Conexión fallida: " . $conn->connect_error);

$mensaje = "";
$mensajeLogin = "";
$mostrarLogin = false; // Para cambiar a la pestaña login automáticamente

// REGISTRO
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['registro'])) {
    $nombre   = $conn->real_escape_string($_POST['nombre']);
    $apellido = $conn->real_escape_string($_POST['apellido']);
    $correo   = $conn->real_escape_string($_POST['correo']);
    $contrasena = $_POST['contrasena'];
    $telefono = $conn->real_escape_string($_POST['celular']);
    $idRol    = 2; // usuario normal

    $hash = password_hash($contrasena, PASSWORD_BCRYPT);

    $check = $conn->query("SELECT * FROM USUARIO WHERE email='$correo'");
    if ($check->num_rows > 0) {
        $mensaje = "⚠️ Correo ya registrado";
    } else {
        $sql = "INSERT INTO USUARIO (nombre, apellido, email, contrasena, telefono, idRol)
                VALUES ('$nombre', '$apellido', '$correo', '$hash', '$telefono', '$idRol')";
        if ($conn->query($sql) === TRUE) {
            $mensaje = "✅ Registrado correctamente";
            $mostrarLogin = true; // Deslizar a login
        } else {
            $mensaje = "❌ Error: " . $conn->error;
        }
    }
}

// LOGIN
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['login'])) {
    $correo = $conn->real_escape_string($_POST['correo']);
    $contrasena = $_POST['contrasena'];

    $result = $conn->query("SELECT * FROM USUARIO WHERE email='$correo'");
    if ($result->num_rows == 0) {
        $mensajeLogin = "❌ Correo o contraseña incorrectos";
    } else {
        $usuario = $result->fetch_assoc();
        if (password_verify($contrasena, $usuario['contrasena'])) {
            $_SESSION['id_usuario'] = $usuario['id_usuario'];
            $_SESSION['nombre'] = $usuario['nombre'];
            header("Location: dashboard.php");
            exit;
        } else {
            $mensajeLogin = "❌ Correo o contraseña incorrectos";
        }
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Observador de Precios - Registro/Login</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body>
<main class="grid">
  <section class="hero">
    <div class="brand">
      <h1>Observador de Precios Yacuiba</h1>
      <p>Registra tus datos para contribuir con los reportes de precios. Contraseñas protegidas con <strong>bcrypt</strong>.</p>
    </div>
  </section>

  <section class="panel">
    <div class="card">
      <header>
        <h2 id="titulo-form" style="margin:0 0 8px; font-size:20px; color:var(--muted)">Bienvenido/a</h2>
      </header>

      <input type="radio" id="tab-reg" name="tabs" checked>
      <input type="radio" id="tab-log" name="tabs">
      <div class="labels tabs">
        <label class="tab" for="tab-reg">Crear cuenta</label>
        <label class="tab" for="tab-log">Iniciar sesión</label>
      </div>

      <!-- Mensaje de registro -->
      <?php if ($mensaje): ?>
        <p style="text-align:center; color:yellow; margin:5px 0;"><?= $mensaje ?></p>
      <?php endif; ?>

      <div class="content">
        <!-- Registro -->
        <section id="screen-reg" class="screen">
          <form action="" method="POST" novalidate>
            <input type="hidden" name="registro" value="1">
            <div class="field">
              <input type="text" id="nombre" name="nombre" placeholder="Nombre" required maxlength="50" />
              <label for="nombre">Nombre</label>
            </div>
            <div class="field">
              <input type="text" id="apellido" name="apellido" placeholder="Apellido" required maxlength="50" />
              <label for="apellido">Apellido</label>
            </div>
            <div class="field">
              <input type="email" id="correo" name="correo" placeholder="correo@ejemplo.com" required maxlength="100" />
              <label for="correo">Correo electrónico</label>
            </div>
            <div class="row">
              <div class="field">
                <input type="password" id="contrasena" name="contrasena" placeholder="••••••••" minlength="6" required />
                <label for="contrasena">Contraseña</label>
              </div>
              <div class="field">
                <input type="tel" id="celular" name="celular" placeholder="70000000" pattern="[0-9]{8,15}" required />
                <label for="celular">Celular</label>
              </div>
            </div>
            <button class="btn" type="submit">Registrar</button>
          </form>
        </section>

        <!-- Login -->
        <section id="screen-log" class="screen">
          <?php if ($mensajeLogin): ?>
            <p style="color:red; text-align:center; margin:5px 0;"><?= $mensajeLogin ?></p>
          <?php endif; ?>
          <form action="" method="POST">
            <input type="hidden" name="login" value="1">
            <div class="field">
              <input type="email" id="correo-login" name="correo" placeholder="correo@ejemplo.com" required />
              <label for="correo-login">Correo electrónico</label>
            </div>
            <div class="field">
              <input type="password" id="pass-login" name="contrasena" placeholder="••••••••" required />
              <label for="pass-login">Contraseña</label>
            </div>
            <button class="btn" type="submit">Iniciar sesión</button>
          </form>
        </section>
      </div>
    </div>
  </section>
</main>

<script>
<?php if ($mostrarLogin): ?>
  document.getElementById('tab-log').checked = true;
<?php endif; ?>
</script>
<script src="../js/validaciones.js"></script>

</body>
</html>
