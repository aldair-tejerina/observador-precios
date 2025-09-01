<?php
// funciones_precios.php

function validarDatosPrecio($producto, $precio, $tienda, $fecha) {
    $errores = [];
    if ($producto === '')  $errores[] = "Producto requerido";
    if ($tienda === '')    $errores[] = "Tienda requerida";
    if ($precio === '' || !is_numeric($precio) || floatval($precio) <= 0) {
        $errores[] = "Precio inválido";
    }
    if ($fecha === '') $errores[] = "Fecha requerida";

    return $errores;
}

function guardarPrecio($conn, $idUsuario, $producto, $precio, $tienda, $ubicacion, $fecha) {
    $sql = "INSERT INTO REPORTE_PRECIO (idUsuario, producto, precio, tienda, ubicacion, fecha)
            VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    if (!$stmt) return "Error prepare: " . $conn->error;

    $stmt->bind_param("isdsss", $idUsuario, $producto, $precio, $tienda, $ubicacion, $fecha);

    if ($stmt->execute()) {
        $stmt->close();
        return true;
    } else {
        $error = $stmt->error;
        $stmt->close();
        return "Error al guardar: " . $error;
    }
}
