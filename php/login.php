<?php
session_start();

// Conexión
$host = "localhost";
$user = "root";
$pass = "";
$db   = "observador de precios";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) die("Conexión fallida: " . $conn->connect_error);

$mensajeLogin = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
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
            header("Location: ../interfaz login/dashboard.php");
            exit;
        } else {
            $mensajeLogin = "❌ Correo o contraseña incorrectos";
        }
    }
}

$conn->close();
?>
