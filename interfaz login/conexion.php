<?php
$servername = "localhost";   // o la IP de tu servidor MySQL
$username   = "root";        // usuario de MySQL
$password   = "";            // contraseña de MySQL (si tienes, cámbiala)
$dbname     = "observador de precios"; // nombre de tu base de datos

// Crear conexión
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar conexión
if ($conn->connect_error) {
    die("❌ Error de conexión: " . $conn->connect_error);
}
?>
