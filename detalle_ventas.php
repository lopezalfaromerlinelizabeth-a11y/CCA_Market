<?php
session_start();
if (!isset($_SESSION["cargo"])) {
    header("Location: ../servicios/login.php");
    exit;
}

error_reporting(E_ALL);
ini_set('display_errors', 1);
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// Conexión según cargo
switch (strtolower($_SESSION["cargo"])) {
    case "cajero": require_once "../config/conexion_cajero.php"; $conexion = conexionBDcajero::conectar(); break;
    case "supervisor": require_once "../config/conexion_supervisor.php"; $conexion = conexionBDsupervisor::conectar(); break;
    case "inventario": require_once "../config/conexion_inventario.php"; $conexion = conexionBDinventario::conectar(); break;
    case "auditor": require_once "../config/conexion_auditor.php"; $conexion = conexionBDauditor::conectar(); break;
    case "gerente": require_once "../config/conexion_gerente.php"; $conexion = conexionBDgerente::conectar(); break;
    default: die("Cargo no reconocido.");
}

$id_venta = intval($_GET["id_venta"]);
echo "<h1>Detalle de la Venta #$id_venta</h1>";
echo "<a href='ventas.php'>Volver a Ventas</a>";

// --- Función para actualizar el total en ventas ---
function actualizarTotalVenta($conexion, $id_venta) {
    $sql_total = "SELECT SUM(subtotal) AS total FROM detalle_ventas WHERE venta=?";
    $stmt_total = $conexion->prepare($sql_total);
    $stmt_total->bind_param("i", $id_venta);
    $stmt_total->execute();
    $resultado_total = $stmt_total->get_result();
    $fila_total = $resultado_total->fetch_assoc();
    $nuevo_total = $fila_total["total"] ?? 0;

    $sql_update = "UPDATE ventas SET total=? WHERE id_venta=?";
    $stmt_update = $conexion->prepare($sql_update);
    $stmt_update->bind_param("di", $nuevo_total, $id_venta);
    $stmt_update->execute();
}

// --- CREATE Detalle ---
if (isset($_POST["accion"]) && $_POST["accion"] == "crear_detalle") {
    try {
        $producto = $_POST["producto"];
        $cantidad = $_POST["cantidad"];

        // Buscar precio unitario
        $sql_precio = "SELECT precio FROM productos WHERE id_producto=?";
        $stmt_precio = $conexion->prepare($sql_precio);
        $stmt_precio->bind_param("i", $producto);
        $stmt_precio->execute();
        $resultado_precio = $stmt_precio->get_result();
        $fila_precio = $resultado_precio->fetch_assoc();
        $precio = $fila_precio["precio"];

        $subtotal = $precio * $cantidad;

        $sql = "INSERT INTO detalle_ventas (venta, producto, cantidad, subtotal) VALUES (?, ?, ?, ?)";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("iiid", $id_venta, $producto, $cantidad, $subtotal);
        $stmt->execute();

        actualizarTotalVenta($conexion, $id_venta);
        echo "✅ Detalle registrado y total actualizado.";
    } catch (mysqli_sql_exception $e) {
        echo $e->getMessage();
    }
}

// --- UPDATE Detalle ---
if (isset($_POST["accion"]) && $_POST["accion"] == "editar_detalle") {
    try {
        $producto = $_POST["producto"];
        $cantidad = $_POST["cantidad"];

        $sql_precio = "SELECT precio FROM productos WHERE id_producto=?";
        $stmt_precio = $conexion->prepare($sql_precio);
        $stmt_precio->bind_param("i", $producto);
        $stmt_precio->execute();
        $resultado_precio = $stmt_precio->get_result();
        $fila_precio = $resultado_precio->fetch_assoc();
        $precio = $fila_precio["precio"];

        $subtotal = $precio * $cantidad;

        $sql = "UPDATE detalle_ventas SET cantidad=?, subtotal=? WHERE venta=? AND producto=?";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("diii", $cantidad, $subtotal, $id_venta, $producto);
        $stmt->execute();

        actualizarTotalVenta($conexion, $id_venta);
        echo "✅ Detalle actualizado y total recalculado.";
    } catch (mysqli_sql_exception $e) {
        echo $e->getMessage();
    }
}

// --- DELETE Detalle ---
if (isset($_POST["accion"]) && $_POST["accion"] == "eliminar_detalle") {
    try {
        $producto = $_POST["producto"];
        $sql = "DELETE FROM detalle_ventas WHERE venta=? AND producto=?";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("ii", $id_venta, $producto);
        $stmt->execute();

        actualizarTotalVenta($conexion, $id_venta);
        echo "✅ Detalle eliminado y total recalculado.";
    } catch (mysqli_sql_exception $e) {
        echo $e->getMessage();
    }
}

// --- READ Detalles ---
try {
    $sql_det = "SELECT d.producto, p.nombre, d.cantidad, d.subtotal
                FROM detalle_ventas d
                INNER JOIN productos p ON d.producto = p.id_producto
                WHERE d.venta=?";
    $stmt_det = $conexion->prepare($sql_det);
    $stmt_det->bind_param("i", $id_venta);
    $stmt_det->execute();
    $resultado_det = $stmt_det->get_result();
} catch (mysqli_sql_exception $e) {
    echo $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Detalle de Ventas</title>
    <!-- Aquí enlazas tu CSS -->
    <link rel="stylesheet" href="../css/general.css">
</head>
<body>
    

    <!-- Aquí va tu tabla y formularios -->
    <table>
        <tr><th>ID Producto</th><th>Nombre</th><th>Cantidad</th><th>Subtotal</th><th>Acciones</th></tr>
        <?php while (isset($resultado_det) && $fila = $resultado_det->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $fila["producto"]; ?></td>
            <td><?php echo $fila["nombre"]; ?></td>
            <td><?php echo $fila["cantidad"]; ?></td>
            <td><?php echo $fila["subtotal"]; ?></td>
            <td>
                <form method="POST" style="display:inline;">
                    <input type="hidden" name="accion" value="editar_detalle">
                    <input type="hidden" name="producto" value="<?php echo $fila["producto"]; ?>">
                    <input type="number" name="cantidad" value="<?php echo $fila["cantidad"]; ?>" required>
                    <button type="submit">Editar</button>
                </form>
                <form method="POST" style="display:inline;">
                    <input type="hidden" name="accion" value="eliminar_detalle">
                    <input type="hidden" name="producto" value="<?php echo $fila["producto"]; ?>">
                    <button type="submit">Eliminar</button>
                </form>
            </td>
        </tr>
        <?php } ?>
    </table>

    <h3>Registrar Detalle</h3>
    <form method="POST">
        <input type="hidden" name="accion" value="crear_detalle">
        <label>ID Producto:</label>
        <input type="number" name="producto" required><br>
        <label>Cantidad:</label>
        <input type="number" name="cantidad" required><br>
        <button type="submit">Registrar Detalle</button>
    </form>
</body>
</html>
