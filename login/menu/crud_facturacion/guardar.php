<?php

include("conexion.php");

$nombre = $_POST['nombre'];
$rfc = $_POST['rfc'];
$email = $_POST['email'];
$regimen = $_POST['regimen'];
$cfdi = $_POST['cfdi'];

$sql = "INSERT INTO facturante
(nombre, rfc, email, regimen, cfdi)

VALUES

('$nombre', '$rfc', '$email', '$regimen', '$cfdi')";

$resultado = mysqli_query($conexion, $sql);

if($resultado){

    echo "<script>

        alert('Registro Guardado');

        window.location='facturante.php';

    </script>";

}else{

    echo 'Error al Guardar';

}

?>