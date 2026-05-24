<!DOCTYPE html>
<html>
<head>
    <title>Registro</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

<div class="contenedor">
    <h2>Registrarse</h2>

    <form action="guardar_usuario.php" method="POST">

        <label>Usuario</label>
        <input type="text" name="usuario" required>

        <label>Contraseña</label>
        <input type="password" name="clave" required>

        <button type="submit">Registrarme</button>

    </form>

    <a href="principal.php" class="boton-v2">Ya tengo cuenta</a>
</div>

</body>
</html>