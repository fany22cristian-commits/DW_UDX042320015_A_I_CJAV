<?php

include("conexion.php");

$sql = "SELECT * FROM medico";

$resultado = mysqli_query($conexion, $sql);

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Médicos Registrados</title>
    <link rel="stylesheet" href="estilolista.css">
</head>

<body>

<div class="contenedor">

    <div class="logo">
        <img src="logo.jpg" alt="Logo">
    </div>

    <div class="titulo-tabla">
        Datos de Médicos Registrados
    </div>

    <div class="tabla-contenedor">

        <table>

            <tr>

                <th>ID</th>
                <th>Nombre del Médico</th>
                <th>Número de Cédula Profesional</th>
                <th>Tipo de Especialidad</th>
                <th>Órgano Certificador</th>
                <th>Tipo de Servicio Proporcionado</th>
                <th>Acciones</th>

            </tr>

            <?php
            while($fila = mysqli_fetch_assoc($resultado)){
            ?>

            <tr>

                <td>
                    <?php echo $fila['id_medico']; ?>
                </td>

                <td>
                    <?php echo $fila['nombre']; ?>
                </td>

                <td>
                    <?php echo $fila['cedula']; ?>
                </td>

                <td>
                    <?php echo $fila['especialidad']; ?>
                </td>

                <td>
                    <?php echo $fila['certifica']; ?>
                </td>

                <td>
                    <?php echo $fila['servicios']; ?>
                </td>

                <td>

                    <div class="acciones">

                        <a class="btn-editar"
                        href="editar.php?id=<?php
                        echo $fila['id_medico']; ?>">
                        Editar
                        </a>

                        <a class="btn-eliminar"
                        href="eliminar.php?id=<?php
                        echo $fila['id_medico']; ?>">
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

        <a href="servicios.php"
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

