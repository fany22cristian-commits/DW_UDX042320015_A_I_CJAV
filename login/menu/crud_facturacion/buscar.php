<?php
include("conexion.php");
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Buscar Facturantes</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>

<div class="contenedor">

    <div class="logo">
        <img src="logo.jpg" alt="Logo">
    </div>

    <div class="titulo">
        Buscar Facturantes
    </div>

    <form method="GET"
    action=""
    class="formulario">

        <div class="grupo">

            <label>
                Nombre del Facturante:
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

    $sql = "SELECT * FROM facturante
    WHERE nombre LIKE '%$buscar%'";

    $resultado = mysqli_query($conexion, $sql);

?>

<div class="tabla-contenedor">

<table class="tabla-busqueda">

    <tr>

        <th>ID</th>
        <th>Nombre</th>
        <th>RFC</th>
        <th>Correo electrónico</th>
        <th>Régimen Fiscal</th>
        <th>CFDI</th>

    </tr>

    <?php
    while($fila = mysqli_fetch_assoc($resultado)){
    ?>

    <tr>

        <td><?php echo $fila['id_facturante']; ?></td>
        <td><?php echo $fila['nombre']; ?></td>
        <td><?php echo $fila['rfc']; ?></td>
        <td><?php echo $fila['email']; ?></td>
        <td><?php echo $fila['regimen']; ?></td>
        <td><?php echo $fila['cfdi']; ?></td>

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
    onclick="window.location.href='/menu/crud_facturacion/facturante.php'">

</div>

</div>

</body>
</html>