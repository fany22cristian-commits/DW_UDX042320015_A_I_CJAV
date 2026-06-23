<?php

include("conexion.php");

$id = $_GET['id'];

$sql = "SELECT * FROM medico
WHERE id_medico='$id'";

$resultado = mysqli_query($conexion, $sql);

$fila = mysqli_fetch_assoc($resultado);

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Editar Médico</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>

<div class="contenedor">

    <div class="logo">
        <img src="logo.jpg" alt="Logo">
    </div>

    <div class="titulo">
        Editar datos del Médico
    </div>

    <form action="actualizar.php"
    method="POST"
    class="formulario">

        <input type="hidden"
        name="id"
        value="<?php echo $fila['id_medico']; ?>">

        <div class="grupo">

            <label>1. Nombre del Médico:</label>

            <input type="text"
            name="nombre"
            value="<?php echo $fila['nombre']; ?>">

        </div>

        <div class="grupo">

            <label>2. Número de Cédula Profesional:</label>

            <input type="text"
            name="cedula"
            value="<?php echo $fila['cedula']; ?>">

        </div>

        <div class="grupo">

            <label>3. Tipo de Especialidad:</label>

            <input type="text"
            name="especialidad"
            value="<?php echo $fila['especialidad']; ?>">

        </div>

        <div class="grupo">

            <label>4. Órgano Certificador:</label>

            <input type="text"
            name="certifica"
            value="<?php echo $fila['certifica']; ?>">

        </div>

        <div class="grupo">

            <label>5. Tipo de Servicio Proporcionado:</label>

            <input type="text"
            name="servicios"
            value="<?php echo $fila['servicios']; ?>">

        </div>

        <input type="submit"
        value="Actualizar"
        class="boton">

        <input type="button"
        value="Inicio"
        class="boton"
        onclick="window.location.href='/menu/inicio.html'">

    </form>

</div>

</body>
</html>