<?php
session_start();

if (!isset($_SESSION["cargo"])) {
    header("Location: ../servicios/login.php");
    exit;
}

// Mostrar errores en pantalla y forzar excepciones de MySQL
error_reporting(E_ALL);
ini_set('display_errors', 1);
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// Cargar conexión según el cargo
switch (strtolower($_SESSION["cargo"])) {
    case "cajero":
        require_once "../config/conexion_cajero.php";
        $conexion = conexionBDcajero::conectar();
        break;
    case "supervisor":
        require_once "../config/conexion_supervisor.php";
        $conexion = conexionBDsupervisor::conectar();
        break;
    case "inventario":
        require_once "../config/conexion_inventario.php";
        $conexion = conexionBDinventario::conectar();
        break;
    case "auditor":
        require_once "../config/conexion_auditor.php";
        $conexion = conexionBDauditor::conectar();
        break;
    case "gerente":
        require_once "../config/conexion_gerente.php";
        $conexion = conexionBDgerente::conectar();
        break;
    default:
        die("Cargo no reconocido.");
}

// --- CREATE (Registrar Venta) ---
if (isset($_POST["accion"]) && $_POST["accion"] == "crear") {
    try {
        $empleado = $_POST["empleado"];
        $fecha    = $_POST["fecha"];
        $total    = $_POST["total"];

        $sql = "INSERT INTO ventas (empleado, fecha, total) VALUES (?, ?, ?)";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("isd", $empleado, $fecha, $total);
        $stmt->execute();
        echo "✅ Venta registrada correctamente.";
    } catch (mysqli_sql_exception $e) {
        echo $e->getMessage();
    }
}

// --- UPDATE (Editar Venta: todos los campos) ---
if (isset($_POST["accion"]) && $_POST["accion"] == "editar") {
    try {
        $id_venta = $_POST["id_venta"];
        $empleado = $_POST["empleado"];
        $fecha    = $_POST["fecha"];
        $total    = $_POST["total"];

        $sql = "UPDATE ventas SET empleado=?, fecha=?, total=? WHERE id_venta=?";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("isdi", $empleado, $fecha, $total, $id_venta);
        $stmt->execute();
        echo "✅ Venta actualizada correctamente.";
    } catch (mysqli_sql_exception $e) {
        echo $e->getMessage();
    }
}

// --- DELETE (Eliminar Venta + detalles) ---
if (isset($_POST["accion"]) && $_POST["accion"] == "eliminar") {
    try {
        $id_venta = $_POST["id_venta"];

        // Primero eliminar los detalles asociados
        $sql_detalle = "DELETE FROM detalle_ventas WHERE venta=?";
        $stmt_detalle = $conexion->prepare($sql_detalle);
        $stmt_detalle->bind_param("i", $id_venta);
        $stmt_detalle->execute();

        // Luego eliminar la venta
        $sql = "DELETE FROM ventas WHERE id_venta=?";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("i", $id_venta);
        $stmt->execute();

        echo "✅ Venta y detalles eliminados correctamente.";
    } catch (mysqli_sql_exception $e) {
        echo $e->getMessage();
    }
}

// --- READ (Mostrar Ventas) ---
$sql = "SELECT v.id_venta, e.id_empleado, e.nombre AS empleado, v.fecha, v.total 
        FROM ventas v 
        INNER JOIN empleados e ON v.empleado = e.id_empleado";
$resultado = $conexion->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>CRUD Ventas</title>
    <link rel="stylesheet" href="../css/general.css">

</head>
<body>
    <h1>Gestión de Ventas</h1>
    <p>Usuario: <?php echo $_SESSION["usuario"]; ?> | Cargo: <?php echo $_SESSION["cargo"]; ?></p>
    <a href="../public/dashboard.php">Volver al Dashboard</a>

    <h2>Registrar Venta</h2>
    <form method="POST">
        <input type="hidden" name="accion" value="crear">
        <label>ID Empleado:</label>
        <input type="number" name="empleado" required><br>
        <label>Fecha:</label>
        <input type="date" name="fecha" required><br>
        <label>Total:</label>
        <input type="number" step="0.01" name="total" required><br>
        <button type="submit">Registrar</button>
    </form>

    <h2>Listado de Ventas</h2>
<table border="1">
    <tr>
        <th>ID Venta</th>
        <th>Empleado</th>
        <th>Fecha</th>
        <th>Total</th>
        <th>Acciones</th>
    </tr>
    <?php while ($fila = $resultado->fetch_assoc()) { ?>
    <tr>
        <td><?php echo $fila["id_venta"]; ?></td>
        <td><?php echo $fila["empleado"]; ?></td>
        <td><?php echo $fila["fecha"]; ?></td>
        <td><?php echo $fila["total"]; ?></td>
        <td>
            <!-- Botón para ver detalle -->
            <a href="detalle_ventas.php?id_venta=<?php echo $fila['id_venta']; ?>">
                Ver Detalle
            </a>

            <!-- Formulario de edición -->
            <form method="POST" style="display:inline;">
                <input type="hidden" name="accion" value="editar">
                <input type="hidden" name="id_venta" value="<?php echo $fila["id_venta"]; ?>">
                <label>ID Empleado:</label>
                <input type="number" name="empleado" value="<?php echo $fila["id_empleado"]; ?>" required>
                <label>Fecha:</label>
                <input type="date" name="fecha" value="<?php echo $fila["fecha"]; ?>" required>
                <label>Total:</label>
                <input type="number" step="0.01" name="total" value="<?php echo $fila["total"]; ?>" required>
                <button type="submit">Editar</button>
            </form>

            <!-- Formulario de eliminación -->
            <form method="POST" style="display:inline;">
                <input type="hidden" name="accion" value="eliminar">
                <input type="hidden" name="id_venta" value="<?php echo $fila["id_venta"]; ?>">
                <button type="submit">Eliminar</button>
            </form>
        </td>
    </tr>
    <?php } ?>
</table>

</body>
</html>
