<?php
$conexion = mysqli_connect(
    "localhost",
    "root",
    "",
    "crud_php"
);

if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}
?>