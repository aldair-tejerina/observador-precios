<?php
session_start();
require_once "../conexion.php";

// Si no hay sesión, redirigir
if (!isset($_SESSION['id_usuario'])) {
    header("Location: index.php");
    exit;
}

// Agregar producto con validación de nombre único
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['nuevo_producto'])) {
    $nombreProducto = trim($_POST['nombreProducto']);
    $descripcion = trim($_POST['descripcion']);
    $unidadMedida = trim($_POST['unidadMedida']);
    $idCategoria = intval($_POST['idCategoria']);

    if (!empty($nombreProducto) && $idCategoria > 0) {
        // Validar que no exista otro producto con el mismo nombre
        $stmt = $conn->prepare("SELECT id_producto FROM PRODUCTO WHERE nombreProducto = ?");
        $stmt->bind_param("s", $nombreProducto);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $errorAgregar = "Ya existe un producto con ese nombre.";
        } else {
            $stmtInsert = $conn->prepare("INSERT INTO PRODUCTO (nombreProducto, descripcion, unidadMedida, idCategoria) VALUES (?, ?, ?, ?)");
            $stmtInsert->bind_param("sssi", $nombreProducto, $descripcion, $unidadMedida, $idCategoria);
            $stmtInsert->execute();
            $stmtInsert->close();
            header("Location: productos.php");
            exit;
        }

        $stmt->close();
    }
}

// Editar producto con validación de nombre único
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['nombre_producto_edit'])) {
    $id = intval($_POST['id_producto']);
    $nuevoNombre = trim($_POST['nombre_producto_edit']);

    if (!empty($nuevoNombre)) {
        // Validar que no exista otro producto con el mismo nombre
        $stmt = $conn->prepare("SELECT id_producto FROM PRODUCTO WHERE nombreProducto = ? AND id_producto != ?");
        $stmt->bind_param("si", $nuevoNombre, $id);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $errorEditar = "Ya existe un producto con ese nombre.";
        } else {
            $updateStmt = $conn->prepare("UPDATE PRODUCTO SET nombreProducto = ? WHERE id_producto = ?");
            $updateStmt->bind_param("si", $nuevoNombre, $id);
            $updateStmt->execute();
            $updateStmt->close();
            header("Location: productos.php");
            exit;
        }

        $stmt->close();
    }
}

// Eliminar producto (responde JSON como categorías)
if (isset($_GET['eliminar'])) {
    $id = intval($_GET['eliminar']);
    $stmt = $conn->prepare("DELETE FROM PRODUCTO WHERE id_producto = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        http_response_code(200);
        echo json_encode(["mensaje" => "Producto eliminado"]);
    } else {
        http_response_code(500);
        echo json_encode(["mensaje" => "Error al eliminar"]);
    }
    $stmt->close();
    exit;
}

// Obtener categorías
$categorias = $conn->query("SELECT * FROM CATEGORIA ORDER BY nombreCategoria ASC");

// Obtener todos los productos con sus categorías
$result = $conn->query("SELECT p.*, c.nombreCategoria 
                        FROM PRODUCTO p 
                        LEFT JOIN CATEGORIA c ON p.idCategoria = c.id_categoria
                        ORDER BY p.nombreProducto ASC");
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Gestionar Productos</title>
    <link rel="stylesheet" href="../css/style_productos.css">
</head>

<body>
    <header>
        <div class="header-container">
            <h1>📦 Gestionar Productos</h1>
            <nav>
                <ul>
                    <li><a href="../dashboard.php">🏠 Volver al Panel</a></li>
                    <li><a href="categorias.php">📂 Gestionar Categorías</a></li>
                    <li><a href="../index.php">🚪 Cerrar Sesión</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <!-- Formulario para agregar -->
        <section>
            <h2>➕ Agregar Producto</h2>
            <?php if(isset($errorAgregar)): ?>
                <div class="error" style="color:red; margin-bottom:10px;"><?= $errorAgregar ?></div>
            <?php endif; ?>
            <form method="POST">
                <input type="text" name="nombreProducto" placeholder="Nombre del producto" required>
                <textarea name="descripcion" placeholder="Descripción"></textarea>
                <input type="text" name="unidadMedida" placeholder="Unidad de medida (kg, litro, etc.)">
                <select name="idCategoria" required>
                    <option value="">-- Selecciona una categoría --</option>
                    <?php while ($cat = $categorias->fetch_assoc()): ?>
                        <option value="<?= $cat['id_categoria'] ?>"><?= htmlspecialchars($cat['nombreCategoria']) ?></option>
                    <?php endwhile; ?>
                </select>
                <button type="submit" name="nuevo_producto">Guardar</button>
            </form>
        </section>

        <!-- Listado de productos -->
        <section>
            <h2>📋 Lista de Productos</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Descripción</th>
                        <th>Unidad</th>
                        <th>Categoría</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= $row['id_producto'] ?></td>
                            <td><?= htmlspecialchars($row['nombreProducto']) ?></td>
                            <td><?= htmlspecialchars($row['descripcion']) ?></td>
                            <td><?= htmlspecialchars($row['unidadMedida']) ?></td>
                            <td><?= htmlspecialchars($row['nombreCategoria']) ?></td>
                            <td>
                                <button class="btn editar"
                                    onclick="abrirEditarProducto(<?= $row['id_producto'] ?>, '<?= htmlspecialchars($row['nombreProducto'], ENT_QUOTES) ?>')">
                                    ✏️ Editar
                                </button>
                                <button class="btn eliminar" data-id="<?= $row['id_producto'] ?>">🗑️ Eliminar</button>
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
            <h2>Editar Producto</h2>
            <?php if(isset($errorEditar)): ?>
                <div class="error" style="color:red; margin-bottom:10px;"><?= $errorEditar ?></div>
            <?php endif; ?>
            <form method="POST" id="form-editar-producto">
                <input type="hidden" name="id_producto" id="id_producto">
                <input type="text" name="nombre_producto_edit" id="nombre_producto_edit" required>
                <button type="submit">Guardar Cambios</button>
                <button type="button" onclick="cerrarEditarProducto()" class="cerrar-btn">Cancelar</button>
            </form>
        </div>
    </div>

    <!-- Modal de confirmación -->
    <div id="confirm-modal" class="modal">
        <div class="modal-content">
            <p>¿Estás seguro de que deseas eliminar este producto?</p>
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

    <script src="JavaScript/panel_producto.js"></script>
    <script src="JavaScript/eliminar_productos.js"></script>

</body>
</html>
