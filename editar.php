<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: principal.php");
    exit();
}
include("conexion.php");

$id = $_GET['id'];

$sql = "SELECT * FROM usuarios WHERE id=$id";
$resultado = mysqli_query($conexion, $sql);

$fila = mysqli_fetch_assoc($resultado);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Editar Formulario Registrado</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
<div class="contenedor">
<h2>Editar Formulario</h2>

<form action="actualizar.php" method="POST">

    <input type="hidden" name="id" value="<?= $fila['id'] ?>">

    Nombre:<br>
    <input type="text" name="nombre" value="<?= $fila['nombre'] ?>" required>
    <br><br>

    Correo:<br>
    <input type="email" name="correo" value="<?= $fila['correo'] ?>" required>
    <br><br>

    Teléfono:<br>
    <input type="text" name="telefono" value="<?= $fila['telefono'] ?>">
    <br><br>
    Asunto:<br>
    <select name="asunto" required>
    <option value="">Selecciona un asunto</option>
    <option value="Consulta general" <?= $fila['asunto'] == 'Consulta general' ? 'selected' : '' ?>>
        Consulta general
    </option>
    <option value="Soporte técnico" <?= $fila['asunto'] == 'Soporte técnico' ? 'selected' : '' ?>>
        Soporte técnico
    </option>
    <option value="Información" <?= $fila['asunto'] == 'Información' ? 'selected' : '' ?>>
        Información
    </option>
    <option value="Queja o reclamo" <?= $fila['asunto'] == 'Queja o reclamo' ? 'selected' : '' ?>>
        Queja o reclamo
    </option>
    <option value="Sugerencia" <?= $fila['asunto'] == 'Sugerencia' ? 'selected' : '' ?>>
        Sugerencia
    </option>
    </select>
    <br><br>

    Mensaje:<br>
    <input type="text" name="mensaje" value="<?= $fila['mensaje'] ?>" required>
    <br><br>


    <button type="submit">Actualizar</button>
    <a href="principal.php" class="boton-v2 volver">
        Volver al inicio
        </a>
</form>
</div>
</body>
</html>