<?php

include("conexion.php");

$sql = "SELECT * FROM facturante";

$resultado = mysqli_query($conexion, $sql);

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Facturantes Registrados</title>
    <link rel="stylesheet" href="estilolista.css">
</head>

<body>

<div class="contenedor">

    <div class="logo">
        <img src="logo.jpg" alt="Logo">
    </div>

    <div class="titulo-tabla">
        Datos Facturantes Registrados
    </div>

    <div class="tabla-contenedor">

        <table>

            <tr>

                <th>ID</th>
                <th>Nombre</th>
                <th>RFC</th>
                <th>Correo electrónico</th>
                <th>Régimen Fiscal</th>
                <th>CFDI</th>
                <th>Acciones</th>

            </tr>

            <?php
            while($fila = mysqli_fetch_assoc($resultado)){
            ?>

            <tr>

                <td>
                    <?php echo $fila['id_facturante']; ?>
                </td>

                <td>
                    <?php echo $fila['nombre']; ?>
                </td>

                <td>
                    <?php echo $fila['rfc']; ?>
                </td>

                <td>
                    <?php echo $fila['email']; ?>
                </td>

                <td>
                    <?php echo $fila['regimen']; ?>
                </td>

                <td>
                    <?php echo $fila['cfdi']; ?>
                </td>

                <td>

                    <div class="acciones"> 

                        <a class="btn-editar"
                        href="editar.php?id=<?php
                        echo $fila['id_facturante']; ?>">
                        Editar
                        </a>

                        <a class="btn-eliminar"
                        href="eliminar.php?id=<?php
                        echo $fila['id_facturante']; ?>">
                        Eliminar
                        </a>

                    </div>

                </td>

            </tr>

            <?php
            }
            ?>

        </table>

    </div>

    <div class="contenedor-boton">

        <a href="facturante.php"
        class="btn-nuevo">
        Nuevo Registro
        </a>

    </div>

    <div class="contenedor-boton">

        <a href="/menu/inicio.php"
        class="btn-nuevo">
        Inicio
        </a>

    </div>

</div>

</body>
</html>