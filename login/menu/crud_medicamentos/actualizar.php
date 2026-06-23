<?php

include("conexion.php");

$id = $_POST['id'];
$nombre = $_POST['nombre'];
$dosis = $_POST['dosis'];
$presentacion = $_POST['presentacion'];
$farmaceutica = $_POST['farmaceutica'];
$descripcion = $_POST['descripcion'];

$sql = "UPDATE medicamentos SET

nombre='$nombre',
dosis='$dosis',
presentacion='$presentacion',
farmaceutica='$farmaceutica',
descripcion='$descripcion'

WHERE id_medicamentos='$id'";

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