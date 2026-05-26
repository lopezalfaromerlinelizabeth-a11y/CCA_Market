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

// --- CREATE (Registrar Empleado) ---
if (isset($_POST["accion"]) && $_POST["accion"] == "crear") {
    try {
        $nombre  = $_POST["nombre"];
        $cargo   = $_POST["cargo"];
        $salario = $_POST["salario"];

        $sql = "INSERT INTO empleados (nombre, cargo, salario) VALUES (?, ?, ?)";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("ssd", $nombre, $cargo, $salario);
        $stmt->execute();
        echo "<div class='success'>✅ Empleado registrado correctamente.</div>";
    } catch (mysqli_sql_exception $e) {
        echo "<div class='error'>".$e->getMessage()."</div>";
    }
}

// --- UPDATE (Editar Empleado) ---
if (isset($_POST["accion"]) && $_POST["accion"] == "editar") {
    try {
        $id_empleado = $_POST["id_empleado"];
        $nombre      = $_POST["nombre"];
        $cargo       = $_POST["cargo"];
        $salario     = $_POST["salario"];

        $sql = "UPDATE empleados SET nombre=?, cargo=?, salario=? WHERE id_empleado=?";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("ssdi", $nombre, $cargo, $salario, $id_empleado);
        $stmt->execute();
        echo "<div class='success'>✅ Empleado actualizado correctamente.</div>";
    } catch (mysqli_sql_exception $e) {
        echo "<div class='error'>".$e->getMessage()."</div>";
    }
}

// --- DELETE (Eliminar Empleado) ---
if (isset($_POST["accion"]) && $_POST["accion"] == "eliminar") {
    try {
        $id_empleado = $_POST["id_empleado"];

        $sql = "DELETE FROM empleados WHERE id_empleado=?";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("i", $id_empleado);
        $stmt->execute();
        echo "<div class='success'>✅ Empleado eliminado correctamente.</div>";
    } catch (mysqli_sql_exception $e) {
        echo "<div class='error'>".$e->getMessage()."</div>";
    }
}

// --- READ (Mostrar Empleados) ---
$sql = "SELECT id_empleado, nombre, cargo, salario FROM empleados";
$resultado = $conexion->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>CRUD Empleados</title>
    <link rel="stylesheet" href="../css/general.css">
</head>
<body>
    <h1>Gestión de Empleados</h1>
    <p>Usuario: <?php echo $_SESSION["usuario"]; ?> | Cargo: <?php echo $_SESSION["cargo"]; ?></p>
    <a href="../public/dashboard.php">Volver al Dashboard</a>

    <h2>Registrar Empleado</h2>
    <form method="POST">
        <input type="hidden" name="accion" value="crear">
        <label>Nombre:</label>
        <input type="text" name="nombre" required><br>
        <label>Cargo:</label>
        <input type="text" name="cargo" required><br>
        <label>Salario:</label>
        <input type="number" step="0.01" name="salario" required><br>
        <button type="submit">Registrar</button>
    </form>

    <h2>Listado de Empleados</h2>
    <table>
        <tr>
            <th>ID Empleado</th>
            <th>Nombre</th>
            <th>Cargo</th>
            <th>Salario</th>
            <th>Acciones</th>
        </tr>
        <?php while ($fila = $resultado->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $fila["id_empleado"]; ?></td>
            <td><?php echo $fila["nombre"]; ?></td>
            <td><?php echo $fila["cargo"]; ?></td>
            <td><?php echo $fila["salario"]; ?></td>
            <td>
                <!-- Formulario de edición -->
                <form method="POST" style="display:inline;">
                    <input type="hidden" name="accion" value="editar">
                    <input type="hidden" name="id_empleado" value="<?php echo $fila["id_empleado"]; ?>">
                    <label>Nombre:</label>
                    <input type="text" name="nombre" value="<?php echo $fila["nombre"]; ?>" required>
                    <label>Cargo:</label>
                    <input type="text" name="cargo" value="<?php echo $fila["cargo"]; ?>" required>
                    <label>Salario:</label>
                    <input type="number" step="0.01" name="salario" value="<?php echo $fila["salario"]; ?>" required>
                    <button type="submit">Editar</button>
                </form>

                <!-- Formulario de eliminación -->
                <form method="POST" style="display:inline;">
                    <input type="hidden" name="accion" value="eliminar">
                    <input type="hidden" name="id_empleado" value="<?php echo $fila["id_empleado"]; ?>">
                    <button type="submit">Eliminar</button>
                </form>
            </td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>
