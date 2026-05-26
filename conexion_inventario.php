<?php
class conexionBDinventario
{
    public static function conectar()
    {
        $conexion = new mysqli("localhost", "inventario1", "control9201", "ccamarket");

        if ($conexion->connect_error)
        {
            die("Error: " . $conexion->connect_error);
        }

        $conexion->set_charset("utf8mb4");
        return $conexion;
    }
}
?>