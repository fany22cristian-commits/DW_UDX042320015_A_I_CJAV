<?php

session_start();

include("conexion.php");

$correo = $_POST['username'];
$contrasena = $_POST['password'];

$sql = "SELECT * FROM usuarios
        WHERE correo='$correo'
        AND contrasena='$contrasena'";

$resultado = mysqli_query($conexion, $sql);

if(mysqli_num_rows($resultado) > 0){

    $_SESSION['usuario'] = $correo;

    header("Location: menu/inicio.php");
    exit();

}else{

    header("Location: index.php?error=1");
    exit();
}
?>