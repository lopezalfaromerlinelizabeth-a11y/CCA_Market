<?php
session_start();

if (!isset($_SESSION["cargo"])) {
    header("Location: ../servicios/login.php");
    exit;
}

// =========================
// CONEXIÓN SEGÚN EL CARGO
// =========================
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

// =========================
// DATOS DEMO
// =========================
// =========================
// OBTENER DATOS REALES
// =========================

// TOTAL VENTAS
$sqlVentas = "SELECT COUNT(*) AS total FROM ventas";
$resultadoVentas = mysqli_query($conexion, $sqlVentas);
$ventas = mysqli_fetch_assoc($resultadoVentas)['total'];

// TOTAL PRODUCTOS
$sqlProductos = "SELECT COUNT(*) AS total FROM productos";
$resultadoProductos = mysqli_query($conexion, $sqlProductos);
$productos = mysqli_fetch_assoc($resultadoProductos)['total'];

// TOTAL EMPLEADOS
$sqlEmpleados = "SELECT COUNT(*) AS total FROM empleados";
$resultadoEmpleados = mysqli_query($conexion, $sqlEmpleados);
$empleados = mysqli_fetch_assoc($resultadoEmpleados)['total'];

?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Dashboard General</title>

<style>

/* =========================
   RESET
========================= */

*{
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: "Segoe UI", sans-serif;
}

/* =========================
   BODY
========================= */

body{
    min-height: 100vh;
    background: linear-gradient(135deg, #0f172a, #1e293b);
    color: white;
    display: flex;
}

/* =========================
   SIDEBAR
========================= */

nav{
    width: 260px;
    background: rgba(15, 23, 42, 0.97);
    padding: 30px 20px;
    border-right: 1px solid rgba(255,255,255,0.08);
    display: flex;
    flex-direction: column;
}

.logo{
    margin-bottom: 40px;
}

.logo h2{
    font-size: 28px;
    color: #60a5fa;
}

nav ul{
    list-style: none;
}

nav ul li{
    margin-bottom: 15px;
}

nav ul li a{
    text-decoration: none;
    color: #cbd5e1;
    display: block;
    padding: 15px 18px;
    border-radius: 14px;
    transition: 0.3s ease;
    background: rgba(255,255,255,0.03);
    font-size: 16px;
    font-weight: 500;
}

nav ul li a:hover{
    background: linear-gradient(135deg, #2563eb, #3b82f6);
    color: white;
    transform: translateX(5px);
    box-shadow: 0 8px 20px rgba(37,99,235,0.3);
}

/* =========================
   CONTENIDO
========================= */

.dashboard{
    flex: 1;
    padding: 30px;
}

/* =========================
   HEADER
========================= */

header{
    background: rgba(255,255,255,0.06);
    border: 1px solid rgba(255,255,255,0.08);
    border-radius: 22px;
    padding: 25px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
    backdrop-filter: blur(10px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
}

header h1{
    font-size: 32px;
    margin-bottom: 5px;
}

header p{
    color: #cbd5e1;
    font-size: 15px;
}

.logout{
    text-decoration: none;
    background: linear-gradient(135deg, #ef4444, #dc2626);
    color: white;
    padding: 12px 24px;
    border-radius: 12px;
    font-weight: bold;
    transition: 0.3s;
}

.logout:hover{
    transform: scale(1.05);
    box-shadow: 0 8px 20px rgba(239,68,68,0.4);
}

/* =========================
   MAIN
========================= */

.main-card{
    background: rgba(255,255,255,0.06);
    border-radius: 22px;
    padding: 35px;
    border: 1px solid rgba(255,255,255,0.08);
    backdrop-filter: blur(10px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
}

.main-card h2{
    font-size: 30px;
    margin-bottom: 15px;
}

.main-card p{
    color: #cbd5e1;
    line-height: 1.7;
    margin-bottom: 30px;
    font-size: 16px;
}

/* =========================
   TARJETAS
========================= */

.cards{
    display: grid;
    grid-template-columns: repeat(auto-fit,minmax(220px,1fr));
    gap: 20px;
}

.card{
    background: rgba(255,255,255,0.05);
    padding: 25px;
    border-radius: 18px;
    border: 1px solid rgba(255,255,255,0.06);
    transition: 0.3s;
}

.card:hover{
    transform: translateY(-6px);
    background: rgba(255,255,255,0.08);
}

.card h3{
    font-size: 20px;
    margin-bottom: 10px;
}

.card span{
    font-size: 40px;
    font-weight: bold;
    color: #60a5fa;
}

/* =========================
   FOOTER
========================= */

footer{
    margin-top: 30px;
    text-align: center;
    color: #94a3b8;
    font-size: 14px;
}

/* =========================
   RESPONSIVE
========================= */

@media(max-width: 900px){

    body{
        flex-direction: column;
    }

    nav{
        width: 100%;
        border-right: none;
        border-bottom: 1px solid rgba(255,255,255,0.08);
    }

    header{
        flex-direction: column;
        gap: 20px;
        text-align: center;
    }

}

</style>
</head>

<body>

<!-- =========================
     SIDEBAR
========================= -->

<nav>

    <div class="logo">
        <h2>CCA Market</h2>
    </div>

    <ul>
        <li><a href="../servicios/ventas.php">💰 Ventas</a></li>

        <li><a href="../servicios/productos.php">📦 Productos</a></li>

        <li><a href="../servicios/empleados.php">👨‍💼 Empleados</a></li>

    </ul>

</nav>

<!-- =========================
     CONTENIDO PRINCIPAL
========================= -->

<div class="dashboard">

    <!-- HEADER -->

    <header>

        <div>
            <h1>
                Bienvenido,
                <?php echo $_SESSION["usuario"]; ?>
            </h1>

            <p>
                Cargo:
                <?php echo ucfirst($_SESSION["cargo"]); ?>
            </p>
        </div>

        <a href="logout.php" class="logout">
            Cerrar sesión
        </a>

    </header>

    <!-- MAIN -->

    <main>

        <div class="main-card">

            <h2>Panel Principal</h2>

            <p>
                Administra el sistema desde este panel principal.
                Dependiendo de los privilegios asignados a tu usuario,
                podrás acceder a diferentes módulos del sistema.
            </p>

            <!-- TARJETAS -->

            <div class="cards">

                <div class="card">
                    <h3>Ventas</h3>
                    <span><?php echo $ventas; ?></span>
                </div>

                <div class="card">
                    <h3>Productos</h3>
                    <span><?php echo $productos; ?></span>
                </div>

                <div class="card">
                    <h3>Empleados</h3>
                    <span><?php echo $empleados; ?></span>
                </div>

            </div>

        </div>

    </main>

    <!-- FOOTER -->

    <footer>
        Sistema de gestión CCA Market © 2026
    </footer>

</div>

</body>
</html>