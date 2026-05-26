<?php
class conexionBDgerente
{
    public static function conectar()
    {
        $conexion = new mysqli("localhost", "gerente1", "gerencia23*", "ccamarket");

        if ($conexion->connect_error)
        {
            die("Error: " . $conexion->connect_error);
        }

        $conexion->set_charset("utf8mb4");
        return $conexion;
    }
}
?>