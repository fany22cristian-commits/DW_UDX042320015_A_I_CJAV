<?php
include("conexion.php");
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Buscar Médicos</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>

<div class="contenedor">

    <div class="logo">
        <img src="logo.jpg" alt="Logo">
    </div>

    <div class="titulo">
        Buscar Médicos
    </div>

    <form method="GET"
    action=""
    class="formulario">

        <div class="grupo">

            <label>
                Nombre del Médico:
            </label>

            <input type="text"
            name="buscar"
            placeholder="Ingrese el nombre">

        </div>

        <input type="submit"
        value="Buscar"
        class="boton">

    </form>

<?php

if(isset($_GET['buscar'])){

    $buscar = $_GET['buscar'];

    $sql = "SELECT * FROM medico
    WHERE nombre LIKE '%$buscar%'";

    $resultado = mysqli_query($conexion, $sql);

?>

<div class="tabla-contenedor">

<table class="tabla-busqueda">

    <tr>

        <th>ID</th>
        <th>Nombre del Médico</th>
        <th>Cédula</th>
        <th>Especialidad</th>
        <th>Certificación</th>
        <th>Servicios</th>

    </tr>

    <?php
    while($fila = mysqli_fetch_assoc($resultado)){
    ?>

    <tr>

        <td><?php echo $fila['id_medico']; ?></td>
        <td><?php echo $fila['nombre']; ?></td>
        <td><?php echo $fila['cedula']; ?></td>
        <td><?php echo $fila['especialidad']; ?></td>
        <td><?php echo $fila['certifica']; ?></td>
        <td><?php echo $fila['servicios']; ?></td>

    </tr>

    <?php
    }
    ?>

</table>

</div>

<?php
}
?>

<div class="contenedor-boton">

    <input type="button"
    value="Nuevo Registro"
    class="boton"
    onclick="window.location.href='/menu/crud_servicios/servicios.php'">

</div>

</div>

</body>
</html>