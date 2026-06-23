<?php

include("conexion.php");
$sql = "SELECT * FROM medicamentos";
$resultado = mysqli_query($conexion, $sql);

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Medicamentos Registrados</title>
    <link rel="stylesheet" href="estilolista.css">
</head>

<body>
    <div class="contenedor">
        <div class="logo">
            <img src="logo.jpg" alt="Logo">
        </div>

        <div class="titulo-tabla">
            Medicamentos Registrados
        </div>

        <div class="tabla-contenedor">

            <table>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Dosis</th>
                    <th>Presentación</th>
                    <th>Farmacéutica</th>
                    <th>Descripción</th>
                    <th>Acciones</th>
                </tr>

                    <?php
                    while($fila = mysqli_fetch_assoc($resultado)){
                    ?>

                            <tr>
                                <td>
                                    <?php echo $fila['id_medicamentos']; ?>
                                </td>

                                <td>
                                    <?php echo $fila['nombre']; ?>
                                </td>

                                <td>
                                    <?php echo $fila['dosis']; ?>
                                </td>

                                <td>
                                    <?php echo $fila['presentacion']; ?>
                                </td>

                                <td>
                                    <?php echo $fila['farmaceutica']; ?>
                                </td>

                                <td>
                                    <?php echo $fila['descripcion']; ?>
                                </td>

                                <td>
                                    <div class="acciones"> 
                                        <a class="btn-editar" href="editar.php?id=<?php
                                    echo $fila['id_medicamentos']; ?>"> Editar
                                    </a>
                                    <a class="btn-eliminar" href="eliminar.php?id=<?php
                                    echo $fila['id_medicamentos']; ?>"> Eliminar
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
            <a href="farmacia.php" class="btn-nuevo"> Nuevo Registro </a>
        </div>
        <div class="contenedor-boton">
            <a href="inicio.php" class="btn-nuevo">  Inicio </a>
        </div>

    </div>

</body>
</html>