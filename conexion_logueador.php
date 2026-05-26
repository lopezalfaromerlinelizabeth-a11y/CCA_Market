<?php
class conexionBDlogueador
{
    public static function conectar()
    {
        $conexion = new mysqli("localhost", "logueador", "log903*", "ccamarket");

        if ($conexion->connect_error)
        {
            die("Error: " . $conexion->connect_error);
        }

        $conexion->set_charset("utf8mb4");
        return $conexion;
    }
}
?>