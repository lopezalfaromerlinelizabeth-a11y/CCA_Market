<?php
session_start();

if (!isset($_SESSION["cargo"])) {
    header("Location: ../servicios/login.php");
    exit;
}

error_reporting(E_ALL);
ini_set('display_errors', 1);
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// Conexión según el cargo
switch (strtolower($_SESSION["cargo"])) {
    case "cajero": require_once "../config/conexion_cajero.php"; $conexion = conexionBDcajero::conectar(); break;
    case "supervisor": require_once "../config/conexion_supervisor.php"; $conexion = conexionBDsupervisor::conectar(); break;
    case "inventario": require_once "../config/conexion_inventario.php"; $conexion = conexionBDinventario::conectar(); break;
    case "auditor": require_once "../config/conexion_auditor.php"; $conexion = conexionBDauditor::conectar(); break;
    case "gerente": require_once "../config/conexion_gerente.php"; $conexion = conexionBDgerente::conectar(); break;
    default: die("Cargo no reconocido.");
}

// --- CREATE (Registrar Producto) ---
if (isset($_POST["accion"]) && $_POST["accion"] == "crear") {
    try {
        $nombre = $_POST["nombre"];
        $precio = $_POST["precio"];
        $stock  = $_POST["stock"];

        $sql = "INSERT INTO productos (nombre, precio, stock) VALUES (?, ?, ?)";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("sdi", $nombre, $precio, $stock);
        $stmt->execute();
        echo "<div class='success'>✅ Producto registrado correctamente.</div>";
    } catch (mysqli_sql_exception $e) {
        echo "<div class='error'>".$e->getMessage()."</div>";
    }
}

// --- UPDATE (Editar Producto) ---
if (isset($_POST["accion"]) && $_POST["accion"] == "editar") {
    try {
        $id_producto = $_POST["id_producto"];
        $nombre      = $_POST["nombre"];
        $precio      = $_POST["precio"];
        $stock       = $_POST["stock"];

        $sql = "UPDATE productos SET nombre=?, precio=?, stock=? WHERE id_producto=?";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("sdii", $nombre, $precio, $stock, $id_producto);
        $stmt->execute();
        echo "<div class='success'>✅ Producto actualizado correctamente.</div>";
    } catch (mysqli_sql_exception $e) {
        echo "<div class='error'>".$e->getMessage()."</div>";
    }
}

// --- DELETE (Eliminar Producto) ---
if (isset($_POST["accion"]) && $_POST["accion"] == "eliminar") {
    try {
        $id_producto = $_POST["id_producto"];

        $sql = "DELETE FROM productos WHERE id_producto=?";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("i", $id_producto);
        $stmt->execute();
        echo "<div class='success'>✅ Producto eliminado correctamente.</div>";
    } catch (mysqli_sql_exception $e) {
        echo "<div class='error'>".$e->getMessage()."</div>";
    }
}

// --- READ (Mostrar Productos) ---
$sql = "SELECT id_producto, nombre, precio, stock FROM productos";
$resultado = $conexion->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>CRUD Productos</title>
    <link rel="stylesheet" href="../css/general.css">
</head>
<body>
    <h1>Gestión de Productos</h1>
    <p>Usuario: <?php echo $_SESSION["usuario"]; ?> | Cargo: <?php echo $_SESSION["cargo"]; ?></p>
    <a href="../public/dashboard.php">Volver al Dashboard</a>

    <h2>Registrar Producto</h2>
    <form method="POST">
        <input type="hidden" name="accion" value="crear">
        <label>Nombre:</label>
        <input type="text" name="nombre" required><br>
        <label>Precio:</label>
        <input type="number" step="0.01" name="precio" required><br>
        <label>Stock:</label>
        <input type="number" name="stock" required><br>
        <button type="submit">Registrar</button>
    </form>

    <h2>Listado de Productos</h2>
    <table>
        <tr>
            <th>ID Producto</th>
            <th>Nombre</th>
            <th>Precio</th>
            <th>Stock</th>
            <th>Acciones</th>
        </tr>
        <?php while ($fila = $resultado->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $fila["id_producto"]; ?></td>
            <td><?php echo $fila["nombre"]; ?></td>
            <td><?php echo $fila["precio"]; ?></td>
            <td><?php echo $fila["stock"]; ?></td>
            <td>
                <!-- Formulario de edición -->
                <form method="POST" style="display:inline;">
                    <input type="hidden" name="accion" value="editar">
                    <input type="hidden" name="id_producto" value="<?php echo $fila["id_producto"]; ?>">
                    <label>Nombre:</label>
                    <input type="text" name="nombre" value="<?php echo $fila["nombre"]; ?>" required>
                    <label>Precio:</label>
                    <input type="number" step="0.01" name="precio" value="<?php echo $fila["precio"]; ?>" required>
                    <label>Stock:</label>
                    <input type="number" name="stock" value="<?php echo $fila["stock"]; ?>" required>
                    <button type="submit">Editar</button>
                </form>

                <!-- Formulario de eliminación -->
                <form method="POST" style="display:inline;">
                    <input type="hidden" name="accion" value="eliminar">
                    <input type="hidden" name="id_producto" value="<?php echo $fila["id_producto"]; ?>">
                    <button type="submit">Eliminar</button>
                </form>
            </td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>
