<?php
include 'conexion.php';

$accion = $_POST['accion'] ?? null;

if (!$accion) {
    echo json_encode(["error" => "No se recibió la acción"]);
    exit;
}

if ($accion == "crear") {
    $nombre = $_POST['nombre'];
    $email = $_POST['email'];
    $telefono = $_POST['telefono'];

    $sql = "INSERT INTO usuarios (nombre, email, telefono) VALUES ('$nombre','$email','$telefono')";
    echo $conexion->query($sql) ? "ok" : "error";
    exit;
}

if ($accion == "leer") {
    $resultado = $conexion->query("SELECT * FROM usuarios");
    $data = [];
    while ($fila = $resultado->fetch_assoc()) {
        $data[] = $fila;
    }
    echo json_encode($data);
    exit;
}

if ($accion == "eliminar") {
    $id = $_POST['id'];
    echo $conexion->query("DELETE FROM usuarios WHERE id=$id") ? "ok" : "error";
    exit;
}

if ($accion == "editar") {
    $id = $_POST['id'];
    $nombre = $_POST['nombre'];
    $email = $_POST['email'];
    $telefono = $_POST['telefono'];

    $sql = "UPDATE usuarios SET nombre='$nombre', email='$email', telefono='$telefono' WHERE id=$id";
    echo $conexion->query($sql) ? "ok" : "error";
    exit;
}
?>
