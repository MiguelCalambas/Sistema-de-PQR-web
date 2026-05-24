<?php
session_start();
?>

<!DOCTYPE html>
<html>

<head>
    <title>Iniciar sesión</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>

    <div class="contenedor">

        <h2>Iniciar sesion</h2>

        <?php if (isset($_GET['error'])) { ?>
            <p style="color:red; text-align:center;">
                Usuario o contraseña incorrectos
            </p>
        <?php } ?>

        <form action="validar.php" method="POST">

            <form action="validar.php" method="POST">

                <label>Usuario</label>
                <input type="text" name="usuario" required>

                <label>Contraseña</label>
                <input type="password" name="clave" required>

                <button type="submit">Ingresar</button>
                <a href="principal.php" class="boton-v2">Volver</a>

            </form>

    </div>

</body>

</html>