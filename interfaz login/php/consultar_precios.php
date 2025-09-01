<?php
session_start();

// Redirigir si no hay sesión iniciada
if (!isset($_SESSION['id_usuario'])) {
    header("Location: index.php?msg=" . urlencode("Debes iniciar sesión") . "#tab-log");
    exit;
}

// Conexión a la base de datos
$host = "localhost";
$user = "root";
$pass = "";
$db   = "observador de precios";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) die("Conexión fallida: " . $conn->connect_error);
$conn->set_charset("utf8mb4");

// Consulta usando JOIN para obtener nombres y dirección real
$sql = "
    SELECT 
        rp.id_reportePrecio, 
        p.nombreProducto AS producto, 
        t.nombreTienda AS tienda, 
        t.direccion AS direccion, 
        rp.precio, 
        rp.fechaRegistro AS fecha
    FROM REPORTE_PRECIO rp
    LEFT JOIN PRODUCTO p ON rp.idProducto = p.id_producto
    LEFT JOIN TIENDA t ON rp.idTienda = t.id_tienda
    ORDER BY rp.fechaRegistro DESC, rp.id_reportePrecio DESC
    LIMIT 100
";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Visualización de Precios</title>
    <link rel="stylesheet" href="../css/style_consulta.css">
</head>
<body>
    <header>
        <h1>Visualización de Precios</h1>
        <nav>
            <a href="../precios.php">➕ Registrar Precio</a> |
            <a href="../index.php">🚪 Cerrar Sesión</a>
        </nav>
    </header>

    <main>
        <table id="tabla-precios">
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Precio</th>
                    <th>Tienda</th>
                    <th>Dirección</th>
                    <th>Fecha</th>
                </tr>
            </thead>
            <tbody>
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['producto']) ?></td>
                        <td>$<?= number_format($row['precio'], 2) ?></td>
                        <td><?= htmlspecialchars($row['tienda']) ?></td>
                        <td><?= htmlspecialchars($row['direccion']) ?></td>
                        <td><?= htmlspecialchars($row['fecha']) ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="5" style="text-align:center;">No hay registros aún</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </main>

    <script src="../js/consultar_precios.js" defer></script>
</body>
</html>

<?php $conn->close(); ?>
