<?php

include("conexion.php");

$id = $_POST['id'];
$nombre = $_POST['nombre'];
$cedula = $_POST['cedula'];
$especialidad = $_POST['especialidad'];
$certifica = $_POST['certifica'];
$servicios = $_POST['servicios'];

$sql = "UPDATE medico SET

nombre='$nombre',
cedula='$cedula',
especialidad='$especialidad',
certifica='$certifica',
servicios='$servicios'

WHERE id_medico='$id'";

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