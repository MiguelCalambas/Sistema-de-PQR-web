<?php
session_start();
include("conexion.php");

$usuario_login = $_SESSION['usuario'];

$nombre = $_POST['nombre'];
$correo = $_POST['correo'];
$telefono = $_POST['telefono'];
$asunto = $_POST['asunto'];
$mensaje = $_POST['mensaje'];


$sql = "INSERT INTO usuarios
(nombre, correo, telefono, asunto, mensaje, usuario_login)
VALUES
('$nombre', '$correo', '$telefono', '$asunto', '$mensaje', '$usuario_login')";

if (mysqli_query($conexion, $sql)) {
    header("Location: listado.php");
} else {
    echo "Error al guardar";
}
