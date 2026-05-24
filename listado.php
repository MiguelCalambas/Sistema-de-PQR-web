<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

include("conexion.php");

$usuario_login = $_SESSION['usuario'];

if($usuario_login == "admin"){
   
    $sql = "SELECT * FROM usuarios";

}else{
    
    $sql = "SELECT * FROM usuarios
            WHERE usuario_login='$usuario_login'";
}

$resultado = mysqli_query($conexion, $sql);
?>

<!DOCTYPE html>
<html>

<head>
    <title>PQR'S Registrados</title>
    <link rel="stylesheet" href="estilos.css">
    <link rel="stylesheet" href="estilostabla.css">
</head>

<body>

    <h2 style="text-align:center;">PQR'S Registrados</h2>

    <a href="principal.php" class="boton-v2 volver">
        Volver al inicio
    </a>

    <table>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Correo</th>
            <th>Teléfono</th>
            <th>Asunto</th>
            <th>Mensaje</th>
            <th>Acciones</th>
        </tr>

        <?php while ($fila = mysqli_fetch_assoc($resultado)) { ?>
            <tr>
                <td><?= $fila['id'] ?></td>
                <td><?= $fila['nombre'] ?></td>
                <td><?= $fila['correo'] ?></td>
                <td><?= $fila['telefono'] ?></td>
                <td><?= $fila['asunto'] ?></td>
                <td><?= $fila['mensaje'] ?></td>
                <td>
                    <a class="btn-editar" href="editar.php?id=<?= $fila['id'] ?>">
                        Editar
                    </a>

                    <a class="btn-eliminar"
                       href="eliminar.php?id=<?= $fila['id'] ?>"
                       onclick="return confirm('¿Está seguro que desea eliminar este registro?')">
                        Eliminar
                    </a>
                </td>
            </tr>
        <?php } ?>

    </table>

</body>
</html>