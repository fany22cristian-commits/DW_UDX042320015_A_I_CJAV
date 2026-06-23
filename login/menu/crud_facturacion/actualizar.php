<?php

include("conexion.php");

$id = $_POST['id'];
$nombre = $_POST['nombre'];
$rfc = $_POST['rfc'];
$email = $_POST['email'];
$regimen = $_POST['regimen'];
$cfdi = $_POST['cfdi'];

$sql = "UPDATE facturante SET

nombre='$nombre',
rfc='$rfc',
email='$email',
regimen='$regimen',
cfdi='$cfdi'

WHERE id_facturante='$id'";

$resultado = mysqli_query($conexion, $sql);

if($resultado){

    echo "
    <script>

        alert('Datos actualizados');

        window.location='mostrar.php';

    </script>
    ";

}else{

    echo "
    <script>

        alert('Error al actualizar');

        window.location='mostrar.php';

    </script>
    ";
}

?>