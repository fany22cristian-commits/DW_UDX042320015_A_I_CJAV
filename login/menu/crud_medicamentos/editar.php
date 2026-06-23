<?php

include("conexion.php");
$id = $_GET['id'];
$sql = "SELECT * FROM medicamentos
WHERE id_medicamentos='$id'";
$resultado = mysqli_query($conexion, $sql);
$fila = mysqli_fetch_assoc($resultado);

?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Editar Medicamento</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>

<div class="contenedor">
    <div class="logo">
        <img src="logo.jpg" alt="Logo">
    </div>

    <div class="titulo">
        Editar Medicamento
    </div>

    <form action="actualizar.php"
    method="POST"
    class="formulario">

    <input type="hidden"
    name="id"
    value="<?php
    echo $fila['id_medicamentos'];
    ?>">

    <div class="grupo">

        <label>
            1. Introduzca el Nombre del Medicamento:
        </label>
        <input type="text"
        name="nombre"
        value="<?php
        echo $fila['nombre'];
        ?>">
    </div>
    <div class="grupo">
        <label>
            2. Dosis:
        </label>
        <input type="text"
        name="dosis"
        value="<?php
        echo $fila['dosis'];
        ?>">
    </div>
    <div class="grupo">
        <label>
            3. Presentación:
        </label>
        <input type="text"
        name="presentacion"
        value="<?php
        echo $fila['presentacion'];
        ?>">

    </div>

    <div class="grupo">

        <label>
            4. Farmacéutica:
        </label>
        <input type="text"
        name="farmaceutica"
        value="<?php
        echo $fila['farmaceutica'];
        ?>">
    </div>
    <div class="grupo">
        <label>
            5. Descripción:
        </label>
        <textarea name="descripcion"><?php
        echo $fila['descripcion'];
        ?></textarea>
    </div>
    <input type="submit"
    value="Actualizar"
    class="boton">
    <input type="button"
       value="Inicio"
       class="boton"
       onclick="window.location.href='/menu/inicio.php'">
    </form>
</div>

</body>
</html>