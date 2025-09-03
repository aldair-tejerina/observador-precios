<?php
session_start();
require_once "../conexion.php"; // archivo de conexión a MySQL

// Si no hay sesión, redirigir
if (!isset($_SESSION['id_usuario'])) {
    header("Location: index.php");
    exit;
}

// Agregar categoría con validación de nombre único
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['nueva_categoria'])) {
    $nombreCategoria = trim($_POST['nueva_categoria']);
    if (!empty($nombreCategoria)) {
        // Verificar si ya existe
        $stmt = $conn->prepare("SELECT id_categoria FROM CATEGORIA WHERE nombreCategoria = ?");
        $stmt->bind_param("s", $nombreCategoria);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $errorAgregar = "Ya existe una categoría con ese nombre.";
        } else {
            $stmtInsert = $conn->prepare("INSERT INTO CATEGORIA (nombreCategoria) VALUES (?)");
            $stmtInsert->bind_param("s", $nombreCategoria);
            $stmtInsert->execute();
            $stmtInsert->close();
            header("Location: categorias.php");
            exit;
        }

        $stmt->close();
    }
}

// Editar categoría con validación de nombre único
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['nombre_categoria_edit'])) {
    $id = intval($_POST['id_categoria']);
    $nuevoNombre = trim($_POST['nombre_categoria_edit']);
    if (!empty($nuevoNombre)) {
        // Verificar si existe otra categoría con el mismo nombre
        $stmt = $conn->prepare("SELECT id_categoria FROM CATEGORIA WHERE nombreCategoria = ? AND id_categoria != ?");
        $stmt->bind_param("si", $nuevoNombre, $id);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $errorEditar = "Ya existe una categoría con ese nombre.";
        } else {
            $stmtUpdate = $conn->prepare("UPDATE CATEGORIA SET nombreCategoria = ? WHERE id_categoria = ?");
            $stmtUpdate->bind_param("si", $nuevoNombre, $id);
            $stmtUpdate->execute();
            $stmtUpdate->close();
            header("Location: categorias.php");
            exit;
        }

        $stmt->close();
    }
}

// Eliminar categoría
if (isset($_GET['eliminar'])) {
    $id = intval($_GET['eliminar']);
    $stmt = $conn->prepare("DELETE FROM CATEGORIA WHERE id_categoria = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        http_response_code(200);
        echo json_encode(["mensaje" => "Categoría eliminada"]);
    } else {
        http_response_code(500);
        echo json_encode(["mensaje" => "Error al eliminar"]);
    }
    $stmt->close();
    exit;
}

// Obtener todas las categorías
$result = $conn->query("SELECT * FROM CATEGORIA ORDER BY nombreCategoria ASC");
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Gestionar Categorías</title>
    <link rel="stylesheet" href="../css/style_categorias.css">
</head>

<body>
    <header>
        <div class="header-container">
            <h1>📂 Gestión de Categorías</h1>
            <nav>
                <ul>
                    <li><a href="../dashboard.php">🏠 Panel Principal</a></li>
                    <li><a href="productos.php">📦 Productos</a></li>
                    <li><a href="../index.php">🚪 Cerrar Sesión</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="container">
        <!-- Formulario para agregar -->
        <section class="card">
            <h2>➕ Nueva Categoría</h2>
            <?php if(isset($errorAgregar)): ?>
                <div class="error" style="color:red; margin-bottom:10px;"><?= $errorAgregar ?></div>
            <?php endif; ?>
            <form method="POST" class="form-categoria">
                <input type="text" name="nueva_categoria" placeholder="Nombre de la categoría" required>
                <button type="submit">Guardar</button>
            </form>
        </section>

        <!-- Listado de categorías -->
        <section class="card">
            <h2>📋 Lista de Categorías</h2>
            <table class="tabla-categorias">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= $row['id_categoria'] ?></td>
                            <td><?= htmlspecialchars($row['nombreCategoria']) ?></td>
                            <td>
                                <button class="btn editar"
                                    onclick="abrirEditar(<?= $row['id_categoria'] ?>, '<?= htmlspecialchars($row['nombreCategoria'], ENT_QUOTES) ?>')">
                                    ✏️ Editar
                                </button>
                                <button class="btn eliminar" data-id="<?= $row['id_categoria'] ?>">🗑️ Eliminar</button>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </section>
    </main>

    <!-- Panel lateral para editar -->
    <div id="panel-editar" class="panel-editar">
        <div class="panel-contenido">
            <h2>Editar Categoría</h2>
            <?php if(isset($errorEditar)): ?>
                <div class="error" style="color:red; margin-bottom:10px;"><?= $errorEditar ?></div>
            <?php endif; ?>
            <form method="POST" id="form-editar">
                <input type="hidden" name="id_categoria" id="id_categoria">
                <input type="text" name="nombre_categoria_edit" id="nombre_categoria_edit" required>
                <button type="submit">Guardar Cambios</button>
                <button type="button" onclick="cerrarEditar()" class="cerrar-btn">Cancelar</button>
            </form>
        </div>
    </div>

    <!-- Modal de confirmación -->
    <div id="confirm-modal" class="modal">
        <div class="modal-content">
            <p>¿Estás seguro de que deseas eliminar esta categoría?</p>
            <div class="modal-buttons">
                <button id="confirm-yes" class="btn confirmar">Sí, eliminar</button>
                <button id="confirm-no" class="btn cancelar">Cancelar</button>
            </div>
        </div>
    </div>

    <!-- Toast -->
    <div id="toast" class="toast"></div>

    <footer>
        <p>© 2025 Observador de Precios | Proyecto académico</p>
    </footer>

    <script src="panel.js"></script>
    <script src="eliminar.js?v=<?= time() ?>"></script>
</body>
</html>
