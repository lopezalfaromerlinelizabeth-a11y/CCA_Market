<?php
class conexionBDcajero
{
    public static function conectar()
    {
        $conexion = new mysqli("localhost", "cajero1", "caja1283", "ccamarket");

        if ($conexion->connect_error)
        {
            die("Error: " . $conexion->connect_error);
        }

        $conexion->set_charset("utf8mb4");
        return $conexion;
    }
}
?>