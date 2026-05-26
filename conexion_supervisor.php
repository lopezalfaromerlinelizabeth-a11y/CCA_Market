<?php
class conexionBDsupervisor
{
    public static function conectar()
    {
        $conexion = new mysqli("localhost", "supervisor1", "supervisa8932*", "ccamarket");

        if ($conexion->connect_error)
        {
            die("Error: " . $conexion->connect_error);
        }

        $conexion->set_charset("utf8mb4");
        return $conexion;
    }
}
?>