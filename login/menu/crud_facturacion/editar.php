<?php

include("conexion.php");

$id = $_GET['id'];

$sql = "SELECT * FROM facturante
WHERE id_facturante='$id'";

$resultado = mysqli_query($conexion, $sql);

$fila = mysqli_fetch_assoc($resultado);

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Editar Facturante</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>

<div class="contenedor">

    <div class="logo">
        <img src="logo.jpg" alt="Logo">
    </div>

    <div class="titulo">
        Editar datos.
    </div>

    <form action="actualizar.php"
    method="POST"
    class="formulario">

        <input type="hidden"
        name="id"
        value="<?php echo $fila['id_facturante']; ?>">

        <div class="grupo">

            <label>1. Nombre facturante:</label>

            <input type="text"
            name="nombre"
            value="<?php echo $fila['nombre']; ?>">

        </div>

        <div class="grupo">

            <label>2. RFC:</label>

            <input type="text"
            name="rfc"
            value="<?php echo $fila['rfc']; ?>">

        </div>

        <div class="grupo">

            <label>3. Correo electrónico:</label>

            <input type="text"
            name="email"
            value="<?php echo $fila['email']; ?>">

        </div>

        <div class="grupo">

            <label>4. Régimen Fiscal:</label>

            <input type="text"
            name="regimen"
            value="<?php echo $fila['regimen']; ?>">

        </div>

        <div class="grupo">

            <label>5. Uso de CFDI:</label>

            <textarea name="cfdi"><?php echo $fila['cfdi']; ?></textarea>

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