<?php
session_start();
include("conexion.php");

$usuario = $_POST['usuario'];
$clave = $_POST['clave'];

$sql = "SELECT * FROM usuarios_login
        WHERE usuario='$usuario'
        AND clave='$clave'";

$resultado = mysqli_query($conexion, $sql);

if(mysqli_num_rows($resultado) > 0){

    $_SESSION['usuario'] = $usuario;

    header("Location: principal.php");
    exit();

}else{
    header("Location: login.php?error=1");
    exit();
}
?>