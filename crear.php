<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: principal.php");
    exit();
}
?>

<!DOCTYPE html>

<html>
<head>
    <title>Formularios</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
<div class="contenedor">
<h2>Registrar Formulario</h2>

<form action="guardar.php" method="POST">
    Nombre Completo:<br>
    <input type="text" name="nombre" placeholder="Ej: Miguel Calambas" required><br><br>

    Correo Electronico:<br>
    <input type="email" name="correo" placeholder="Example@gmail.com" required><br><br>

    Teléfono o Celular:<br>
    <input type="number" name="telefono" placeholder="Ej: 3150673237" required><br><br>

    Asunto:<br>
    <select name="asunto" required>
        <option value="">Selecciona un asunto</option>
        <option value="Consulta general">Consulta general</option>
        <option value="Soporte técnico">Soporte técnico</option>
        <option value="Información">Información</option>
        <option value="Queja o reclamo">Queja o reclamo</option>
        <option value="Sugerencia">Sugerencia</option>
    </select><br><br>

    Mensaje:<br>
<textarea name="mensaje" rows="4" cols="42" placeholder="Registra tu solicitud aquí"></textarea><br><br>


    <button type="submit">Guardar</button>
</form>

<br>
<a href="listado.php" class="boton-v2">Ver Formularios Creados</a>

</body>
</html>