<?php
include("conexion.php");

$id = $_GET['id'];

$sql = "DELETE FROM usuarios WHERE id=$id";

if (mysqli_query($conexion, $sql)) {
    header("Location: index.php");
} else {
    echo "Error al eliminar";
}
?>