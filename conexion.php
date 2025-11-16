<?php
$host = "localhost";
$user = "root";
$pass = "dIeg03101";
$db = "formulario_db";

$conexion = new mysqli($host, $user, $pass, $db);

if ($conexion->connect_error) {
    die(json_encode(["error" => "Conexión fallida: " . $conexion->connect_error]));
}
?>
