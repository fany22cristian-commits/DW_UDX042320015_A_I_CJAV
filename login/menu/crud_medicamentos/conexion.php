<?php
$conexion= mysqli_connect(
    "localhost",
    "root",
    "",
    "farmacia"
    );
if(!$conexion){
    die("error de conexión");

}
?>