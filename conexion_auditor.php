<?php
class conexionBDauditor
{
    public static function conectar()
    {
        $conexion = new mysqli("localhost", "auditor1", "audit5023*", "ccamarket");

        if ($conexion->connect_error)
        {
            die("Error: " . $conexion->connect_error);
        }

        $conexion->set_charset("utf8mb4");
        return $conexion;
    }
}
?>