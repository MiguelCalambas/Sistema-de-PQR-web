<?php
include("conexion.php");

$usuario = $_POST['usuario'];
$clave = $_POST['clave'];

$sql = "INSERT INTO usuarios_login (usuario, clave)
VALUES ('$usuario', '$clave')";

if(mysqli_query($conexion, $sql)){
    header("Location: login.php");
    exit();
}else{
    echo "Error al registrar usuario";
}
?>