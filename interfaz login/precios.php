<?php
session_start();
if (!isset($_SESSION['id_usuario'])) {
    header("Location: ../index.php");
    exit;
}
$nombreUsuario = $_SESSION['nombre'];
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Registrar Precios</title>
    <link rel="stylesheet" href="../css/style_precios.css">
    <script src="../js/validaciones_precios.js" defer></script>
</head>

<body>
    <header>
        <h1>Registro de Precios 🛒</h1>
        <p>Usuario: <strong><?php echo htmlspecialchars($nombreUsuario); ?></strong></p>
        <nav>
            <a href="dashboard.php">🏠 Panel Principal</a> |
            <a href="php/consultar_precios.php">📊 Ver Precios</a> |
            <a href="../php/logout.php">🚪 Cerrar Sesión</a>
        </nav>
    </header>

    <main>
        <form action="../php/guardar_precio.php" method="POST" id="formPrecios">
            <label>Producto: <input type="text" name="producto" required></label><br>
            <label>Precio (Bs): <input type="number" name="precio" step="0.01" required></label><br>
            <label>Tienda: <input type="text" name="tienda" required></label><br>
            <label>Ubicación: <input type="text" name="ubicacion"></label><br>
            <label>Fecha Observada: <input type="date" name="fecha" required></label><br>
            <button type="submit">Registrar Precio</button>
        </form>


        <?php if (isset($_GET['ok'])): ?>
            <p class="success">✅ Precio registrado correctamente</p>
        <?php elseif (isset($_GET['error'])): ?>
            <p class="error">❌ Error al registrar el precio</p>
        <?php endif; ?>
    </main>
</body>

</html>