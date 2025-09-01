<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "observador de precios";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) die("Conexión fallida: " . $conn->connect_error);

// Tomar datos del formulario
$nombre   = $conn->real_escape_string($_POST['nombre']);
$apellido = $conn->real_escape_string($_POST['apellido']);
$correo   = $conn->real_escape_string($_POST['correo']);
$contrasena = $_POST['contrasena'];
$telefono = $conn->real_escape_string($_POST['celular']);
$idRol    = 2; // usuario normal

$hash = password_hash($contrasena, PASSWORD_BCRYPT);

// Verificar si el correo ya existe
$check = $conn->query("SELECT * FROM USUARIO WHERE email='$correo'");
if ($check->num_rows > 0) {
    header("Location: interfaz login/index.php?msg=⚠️ Correo ya registrado#tab-reg");
    exit;
}

// Insertar usuario
$sql = "INSERT INTO USUARIO (nombre, apellido, email, contrasena, telefono, idRol)
        VALUES ('$nombre', '$apellido', '$correo', '$hash', '$telefono', '$idRol')";

if ($conn->query($sql) === TRUE) {
    // Redirige al login con mensaje de éxito
    header("Location: interfaz login/index.php?msg=✅ Registro exitoso, inicia sesión#tab-log");
    exit;
} else {
    header("Location: interfaz login/index.php?msg=❌ Error en registro: " . urlencode($conn->error) . "#tab-reg");
    exit;
}

$conn->close();
?>
