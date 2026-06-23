<?php

include("conexion.php");

$id = $_GET['id'];

$sql = "DELETE FROM facturante
WHERE id_facturante='$id'";

$resultado = mysqli_query($conexion, $sql);

if($resultado){

    echo "
    <script>
        alert('Registro eliminado');
        window.location='mostrar.php';
    </script>
    ";

}else{

    echo "
    <script>
        alert('Error al eliminar');
        window.location='mostrar.php';
    </script>
    ";

}

?>