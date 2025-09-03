<?php
session_start();

// Si no hay sesión iniciada, redirigir al login
if (!isset($_SESSION['id_usuario'])) {
    header("Location: index.php");
    exit;
}

$nombreUsuario = $_SESSION['nombre'];
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Panel Principal - Observador de Precios</title>
    <link rel="stylesheet" href="css/style_dashboard.css">
</head>

<body>
    <header>
        <div class="header-container">
            <h1>Bienvenido, <?php echo htmlspecialchars($nombreUsuario); ?> 👋</h1>
            <nav>
                <nav>
                    <ul>
                        <li><a href="precios.php">➕ Registrar Precio</a></li>
                        <li><a href="php/consultar_precios.php">📊 Ver Precios</a></li>
                        <li><a href="php/productos.php">📦 Gestionar Productos</a></li>
                        <li><a href="php/categorias.php">🏷️ Gestionar Categorías</a></li>
                        <li><a href="index.php">🚪 Cerrar Sesión</a></li>
                    </ul>
                </nav>

            </nav>
        </div>
    </header>

    <main>
        <section class="intro">
            <h2>Panel Principal</h2>
            <p>Este es el sistema <strong>Observador de Precios</strong>. Aquí puedes registrar precios observados en tiendas y consultar la base de datos cargada por otros usuarios.</p>
        </section>
    </main>

    <footer>
        <p>© 2025 Observador de Precios | Proyecto académico</p>
    </footer>
</body>

</html>