<?php
session_start();
?>

<!DOCTYPE html>
<html>

<head>
    <title>Sistema de PQR</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>

    <div class="contenedor">

        <h2>Sistema de Gestión de PQR</h2>


        <?php if (isset($_SESSION['usuario'])) { ?>


            <p>Bienvenido, <?= $_SESSION['usuario'] ?></p>
            <p>por favor selecciona la consulta que requieres.
            </p>
            <a href="crear.php" class="boton-v2">
                Crear formulario
            </a>

            <a href="listado.php" class="boton-v2">
                Ver formularios
            </a>

            <a href="logout.php" class="boton-v2"
                onclick="return confirm('¿Está seguro que desea cerrar sesión?')">
                Cerrar sesión
            </a>


        <?php } else { ?>
            <p>Bienvenido, por favor inicie sesion para continuar.
            </p>
            <a href="login.php" class="boton-v2">
                Iniciar sesión
            </a>

            <a href="registro.php" class="boton-v2">
                Registrarse
            </a>

        <?php } ?>

    </div>

</body>

</html>