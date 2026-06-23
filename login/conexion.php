<?php

$servidor = "localhost";
$usuario = "root";
$clave = "";
$basedatos = "usuarioacceso";

$conexion = mysqli_connect(
    $servidor,
    $usuario,
    $clave,
    $basedatos
);

if(!$conexion){
    die("Error de conexión");
}

?>