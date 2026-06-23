<?php

include("conexion.php");

$id = $_GET['id'];

$sql = "DELETE FROM medicamentos
WHERE id_medicamentos='$id'";

$resultado = mysqli_query($conexion, $sql);

if($resultado){

    echo "
    <script>
        alert('Registro eliminado');
        window.location='mostrar.php';
    </script>
    ";

}else{

    echo "Error al eliminar";
}

?>