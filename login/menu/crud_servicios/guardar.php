
<?php

include("conexion.php");

$nombre = $_POST['nombre'];
$cedula = $_POST['cedula'];
$especialidad = $_POST['especialidad'];
$certifica = $_POST['certifica'];
$servicios = $_POST['servicios'];

$sql = "INSERT INTO medico
(nombre, cedula, especialidad, certifica, servicios)

VALUES

('$nombre', '$cedula', '$especialidad', '$certifica', '$servicios')";

$resultado = mysqli_query($conexion, $sql);

if($resultado){

    echo "<script>

        alert('Registro Guardado');

        window.location='servicios.php';

    </script>";

}else{

    echo 'Error al Guardar';

}

?>

