<?php
session_start();

// --- 1) Verificar sesión ---
if (!isset($_SESSION['id_usuario'])) {
    header("Location: ../index.php?msg=" . urlencode("Debes iniciar sesión") . "#tab-log");
    exit;
}

// --- 2) Conexión a la BD ---
$host = "localhost";
$user = "root";
$pass = "";
$db   = "observador de precios";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    header("Location: ../precios.php?error=" . urlencode("Error de conexión: " . $conn->connect_error));
    exit;
}
$conn->set_charset("utf8mb4");

// --- 3) Tomar y sanitizar POST ---
$producto  = isset($_POST['producto'])  ? trim($_POST['producto'])  : '';
$precio    = isset($_POST['precio'])    ? trim($_POST['precio'])    : '';
$tienda    = isset($_POST['tienda'])    ? trim($_POST['tienda'])    : '';
$ubicacion = isset($_POST['ubicacion']) ? trim($_POST['ubicacion']) : '';
$fecha     = isset($_POST['fecha'])     ? trim($_POST['fecha'])     : '';
$idUsuario = (int) $_SESSION['id_usuario'];

// Validaciones simples
$errores = [];
if ($producto === '')  $errores[] = "Producto requerido";
if ($tienda === '')    $errores[] = "Tienda requerida";
if ($precio === '' || !is_numeric($precio) || floatval($precio) <= 0) $errores[] = "Precio inválido (debe ser número mayor a 0)";
if ($fecha === '')     $errores[] = "Fecha requerida";

if (!empty($errores)) {
    header("Location: ../precios.php?error=" . urlencode(implode('; ', $errores)));
    exit;
}

// --- 4) Detectar columnas de REPORTE_PRECIO ---
$cols = [];
$res = $conn->query("SHOW COLUMNS FROM REPORTE_PRECIO");
if ($res) {
    while ($r = $res->fetch_assoc()) {
        $cols[] = $r['Field'];
    }
    $res->free();
} else {
    header("Location: ../precios.php?error=" . urlencode("Tabla REPORTE_PRECIO no encontrada"));
    exit;
}

// Helpers para búsqueda insensitive
function has_col($cols, $name_variants) {
    foreach ($cols as $c) {
        foreach ($name_variants as $v) {
            if (strcasecmp($c, $v) === 0) return $c; // devolver nombre real de columna
        }
    }
    return false;
}

// Posibles nombres de columnas
$col_idUsuario   = has_col($cols, ['idUsuario','id_usuario','idUsuario']);
$col_precio      = has_col($cols, ['precio','precio_valor']);
$col_fecha       = has_col($cols, ['fecha','fechaRegistro','fecha_registro','fecha_registro']);
$col_evidencia   = has_col($cols, ['evidencia','evidence']);
$col_idProducto  = has_col($cols, ['idProducto','id_producto','id_producto']);
$col_idTienda    = has_col($cols, ['idTienda','id_tienda','id_tienda']);
$col_productoTxt = has_col($cols, ['producto','nombre_producto','producto_nombre','nombreProducto']);
$col_tiendaTxt   = has_col($cols, ['tienda','nombre_tienda','nombreTienda']);

// --- 5) Resolver producto: preferir FK si existe, sino usar texto ---
$idProducto = null;
if ($col_idProducto) {
    // buscar id por nombre en tabla PRODUCTO (intentamos columnas comunes)
    $productoTrim = $producto;
    // Buscar producto existente
    $stmt = $conn->prepare("SELECT id_producto FROM PRODUCTO WHERE nombreProducto = ? LIMIT 1");
    if ($stmt) {
        $stmt->bind_param("s", $productoTrim);
        $stmt->execute();
        $r = $stmt->get_result()->fetch_assoc();
        if ($r && isset($r['id_producto'])) {
            $idProducto = (int)$r['id_producto'];
        }
        $stmt->close();
    }
    // si no existe, crear uno
    if (!$idProducto) {
        $stmt2 = $conn->prepare("INSERT INTO PRODUCTO (nombreProducto) VALUES (?)");
        if ($stmt2) {
            $stmt2->bind_param("s", $productoTrim);
            if ($stmt2->execute()) {
                $idProducto = $stmt2->insert_id;
            }
            $stmt2->close();
        }
    }
}

// --- 6) Resolver tienda: preferir FK si existe, sino usar texto ---
$idTienda = null;
if ($col_idTienda) {
    $tiendaTrim = $tienda;
    $stmt = $conn->prepare("SELECT id_tienda FROM TIENDA WHERE nombreTienda = ? LIMIT 1");
    if ($stmt) {
        $stmt->bind_param("s", $tiendaTrim);
        $stmt->execute();
        $r = $stmt->get_result()->fetch_assoc();
        if ($r && isset($r['id_tienda'])) {
            $idTienda = (int)$r['id_tienda'];
        }
        $stmt->close();
    }
    if (!$idTienda) {
        $stmt2 = $conn->prepare("INSERT INTO TIENDA (nombreTienda) VALUES (?)");
        if ($stmt2) {
            $stmt2->bind_param("s", $tiendaTrim);
            if ($stmt2->execute()) {
                $idTienda = $stmt2->insert_id;
            }
            $stmt2->close();
        }
    }
}

// --- 7) Preparar datos para insert dinámico según columnas disponibles ---
$insertCols = [];
$placeholders = [];
$values = [];
$types = "";

// id usuario
if ($col_idUsuario) {
    $insertCols[] = "`$col_idUsuario`";
    $placeholders[] = "?";
    $values[] = $idUsuario;
    $types .= "i";
}

// producto / idProducto
if ($col_idProducto) {
    $insertCols[] = "`$col_idProducto`";
    $placeholders[] = "?";
    $values[] = $idProducto ?? null;
    $types .= "i";
} elseif ($col_productoTxt) {
    $insertCols[] = "`$col_productoTxt`";
    $placeholders[] = "?";
    $values[] = $producto;
    $types .= "s";
}

// tienda / idTienda
if ($col_idTienda) {
    $insertCols[] = "`$col_idTienda`";
    $placeholders[] = "?";
    $values[] = $idTienda ?? null;
    $types .= "i";
} elseif ($col_tiendaTxt) {
    $insertCols[] = "`$col_tiendaTxt`";
    $placeholders[] = "?";
    $values[] = $tienda;
    $types .= "s";
}

// precio
if ($col_precio) {
    $insertCols[] = "`$col_precio`";
    $placeholders[] = "?";
    $values[] = floatval($precio);
    $types .= "d";
}

// fecha
if ($col_fecha) {
    $insertCols[] = "`$col_fecha`";
    $placeholders[] = "?";
    $values[] = $fecha;
    $types .= "s";
}

// ubicacion -> intentar mapear a columna existente (si existe)
$col_ubicacion = has_col($cols, ['ubicacion','ubicación','lugar','localizacion']);
if ($col_ubicacion) {
    $insertCols[] = "`$col_ubicacion`";
    $placeholders[] = "?";
    $values[] = $ubicacion;
    $types .= "s";
}

// evidencia (opcional, si envias algo en formulario)
if ($col_evidencia && isset($_POST['evidencia'])) {
    $insertCols[] = "`$col_evidencia`";
    $placeholders[] = "?";
    $values[] = trim($_POST['evidencia']);
    $types .= "s";
}

// Si no hay columnas mapeables, abortar
if (empty($insertCols)) {
    header("Location: ../precios.php?error=" . urlencode("No hay columnas mapeables en REPORTE_PRECIO"));
    exit;
}

// --- 8) Ejecutar INSERT dinámico ---
$sql = "INSERT INTO REPORTE_PRECIO (" . implode(", ", $insertCols) . ") VALUES (" . implode(", ", $placeholders) . ")";
$stmt = $conn->prepare($sql);
if (!$stmt) {
    header("Location: ../precios.php?error=" . urlencode("Error prepare: " . $conn->error));
    exit;
}

// bind_param dinámico (necesita referencias)
$params = [];
$params[] = $types;
foreach ($values as $k => $v) {
    // for integers/floats cast properly
    if ($types[$k] === "i") $values[$k] = (int)$v;
    if ($types[$k] === "d") $values[$k] = (float)$v;
    $params[] = &$values[$k];
}
call_user_func_array([$stmt, 'bind_param'], $params);

if ($stmt->execute()) {
    $stmt->close();
    $conn->close();
    header("Location: ../precios.php?ok=1");
    exit;
} else {
    $err = $stmt->error;
    $stmt->close();
    $conn->close();
    header("Location: ../precios.php?error=" . urlencode("Error al guardar: " . $err));
    exit;
}
