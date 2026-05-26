<?php
session_start();
require_once("../config/conexion_logueador.php");

$mensaje = "";

// =========================
// LOGIN
// =========================

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $usuario = trim($_POST["usuario"]);
    $cargo   = trim($_POST["cargo"]);

    // CONEXIÓN
    $conexion = conexionBDlogueador::conectar();

    // CONSULTA
    $sql = "SELECT * FROM empleados 
            WHERE nombre = ? AND cargo = ?";

    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("ss", $usuario, $cargo);
    $stmt->execute();

    $resultado = $stmt->get_result();

    // VALIDAR LOGIN
    if ($resultado->num_rows > 0) {

        $empleado = $resultado->fetch_assoc();

        $_SESSION["usuario"] = $empleado["nombre"];
        $_SESSION["cargo"]   = strtolower($empleado["cargo"]);

        header("Location: ../public/dashboard.php");
        exit;

    } else {

        $mensaje = "Usuario o cargo incorrectos.";

    }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Login - CCA Market</title>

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
    display: flex;
    justify-content: center;
    align-items: center;
    background:
    linear-gradient(rgba(15,23,42,0.75),
    rgba(15,23,42,0.75)),
    url("https://images.unsplash.com/photo-1556740749-887f6717d7e4?q=80&w=1600&auto=format&fit=crop");

    background-size: cover;
    background-position: center;
    padding: 20px;
}

/* =========================
   LOGIN CARD
========================= */

.login-container{
    width: 100%;
    max-width: 430px;

    background: rgba(255,255,255,0.08);
    backdrop-filter: blur(12px);

    border: 1px solid rgba(255,255,255,0.1);

    border-radius: 25px;

    padding: 40px;

    box-shadow: 0 10px 35px rgba(0,0,0,0.3);

    animation: aparecer 0.8s ease;
}

/* =========================
   TITULOS
========================= */

.logo{
    text-align: center;
    margin-bottom: 30px;
}

.logo h1{
    font-size: 40px;
    color: white;
    margin-bottom: 10px;
}

.logo p{
    color: #cbd5e1;
    font-size: 15px;
}

/* =========================
   FORM
========================= */

form{
    display: flex;
    flex-direction: column;
}

label{
    margin-bottom: 8px;
    margin-top: 15px;
    color: white;
    font-weight: 500;
}

input{
    width: 100%;
    padding: 14px;
    border: none;
    border-radius: 12px;
    outline: none;
    font-size: 15px;

    background: rgba(255,255,255,0.1);
    color: white;

    border: 1px solid rgba(255,255,255,0.08);

    transition: 0.3s;
}

input:focus{
    border-color: #3b82f6;
    box-shadow: 0 0 15px rgba(59,130,246,0.4);
}

input::placeholder{
    color: #cbd5e1;
}

/* =========================
   BOTON
========================= */

button{
    margin-top: 30px;

    padding: 15px;

    border: none;
    border-radius: 14px;

    background: linear-gradient(135deg, #2563eb, #3b82f6);

    color: white;
    font-size: 16px;
    font-weight: bold;

    cursor: pointer;

    transition: 0.3s;
}

button:hover{
    transform: translateY(-3px);
    box-shadow: 0 10px 20px rgba(37,99,235,0.4);
}

/* =========================
   MENSAJE ERROR
========================= */

.error{
    margin-top: 20px;
    padding: 12px;

    background: rgba(239,68,68,0.15);
    border: 1px solid rgba(239,68,68,0.3);

    border-radius: 10px;

    color: #fecaca;

    text-align: center;
}

/* =========================
   ANIMACION
========================= */

@keyframes aparecer{

    from{
        opacity: 0;
        transform: translateY(25px);
    }

    to{
        opacity: 1;
        transform: translateY(0);
    }

}

/* =========================
   RESPONSIVE
========================= */

@media(max-width: 500px){

    .login-container{
        padding: 30px 25px;
    }

    .logo h1{
        font-size: 32px;
    }

}

</style>

</head>

<body>

<div class="login-container">

    <!-- LOGO -->

    <div class="logo">

        <h1>CCA Market</h1>

        <p>
            Sistema de gestión empresarial
        </p>

    </div>

    <!-- FORMULARIO -->

    <form method="POST" action="login.php">

        <label>Usuario</label>

        <input
            type="text"
            name="usuario"
            placeholder="Ingresa tu usuario"
            required
        >

        <label>Cargo</label>

        <input
            type="text"
            name="cargo"
            placeholder="Ingresa tu cargo"
            required
        >

        <button type="submit">
            Ingresar al sistema
        </button>

    </form>

    <!-- ERROR -->

    <?php if(!empty($mensaje)) { ?>

        <div class="error">
            <?php echo $mensaje; ?>
        </div>

    <?php } ?>

</div>

</body>
</html>