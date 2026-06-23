<?php

$conexion = mysqli_connect(
    "localhost",
    "root",
    "",
    "facturacion"
);

if(!$conexion){

    die("Error de conexión");

}

?>