<?php

include("conexion.php");

$nombre=$_POST['nombre'];
$dosis=$_POST['dosis'];
$presentacion=$_POST['presentacion'];
$farmaceutica=$_POST['farmaceutica'];
$descripcion=$_POST['descripcion'];

$sql = "INSERT INTO medicamentos
(nombre, dosis, presentacion, farmaceutica, descripcion)

VALUES

('$nombre', '$dosis', '$presentacion', '$farmaceutica', '$descripcion')";

$resultado = mysqli_query($conexion, $sql);

if($resultado){
    echo "<script> alert('Registro Guardado');
        window.location='farmacia.php';
    </script>";
}else{
    echo "Error al Guardar";
}

?>