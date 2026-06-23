<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Farmacia</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>
        <div class="contenedor">
                <div class="logo">
                    <img src="logo.jpg">
                </div>    
                <div class="titulo">
                    Registro de Medicamentos
                </div>
                    <form action="guardar.php" method="POST" class="formulario">
                       
                        <div class="grupo">
                            <label> 1. Introduzca el Nombre del Medicamento: </label>
                            <input type="text" name="nombre" required>
                        </div>
                        
                        <div class="grupo">
                            <label> 2. Dosis: </label>
                            <input type="text" name="dosis" required>
                        </div>

                        <div class="grupo">
                            <label> 3. Presentación: </label>
                            <input type="text" name="presentacion" required>
                        </div>

                        <div class="grupo">
                            <label> 4. Farmacéutica: </label>
                            <input type="text" name="farmaceutica" required>
                        </div>

                        <div class="grupo">
                          <label> 5. Descripción: </label>
                           <textarea name="descripcion"></textarea>
                        </div>

                        <input type="submit" value="Registrar" class="boton">

                    </form>

                        <div class="link">
                            <input type="button" value="Ver Registros" class="boton" 
                            onclick="window.location.href='/menu/crud_medicamentos/mostrar.php'">
                            <input type="button" value="Inicio" class="boton" 
                            onclick="window.location.href='/menu/inicio.php'">
                            <input type="button" value="Buscar" class="boton" 
                            onclick="window.location.href='/menu/crud_medicamentos/buscar.php'">
                        </div>
        </div>

</body>
</html>