<?php
session_start();
require_once "db.php";
require_once "funciones_precios.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $idUsuario = $_SESSION["id_usuario"];
    $idProducto = $_POST["producto"] ?? null;
    $idTienda = $_POST["tienda"] ?? null;
    $precio = $_POST["precio"] ?? null;
    $fecha = $_POST["fecha"] ?? date("Y-m-d");
    $evidencia = $_POST["evidencia"] ?? null;

    if (guardarPrecio($conn, $idUsuario, $idProducto, $idTienda, $precio, $fecha, $evidencia)) {
        $_SESSION["alerta"] = ["tipo" => "success", "mensaje" => "✅ Precio registrado con éxito."];
    } else {
        $_SESSION["alerta"] = ["tipo" => "danger", "mensaje" => "❌ Error al registrar el precio. Inténtalo de nuevo."];
    }

    header("Location: precios.php");
    exit;
}
