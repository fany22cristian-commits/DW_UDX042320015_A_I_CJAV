<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Facturante</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>

<div class="contenedor">

    <div class="logo">
        <img src="logo.jpg">
    </div>    

    <div class="titulo">
        Registro de Facturantes
    </div>

    <form action="guardar.php"
    method="POST"
    class="formulario">
                       
        <div class="grupo">

            <label>
                1. Nombre facturante:
            </label>

            <input type="text"
            name="nombre"
            required>
        </div>
                        
        <div class="grupo">

            <label>
                2. RFC:
            </label>

            <input type="text"
            name="rfc"
            required>
        </div>

        <div class="grupo">

            <label>
                3. Correo electrónico:
            </label>

            <input type="text"
            name="email"
            required>
        </div>

        <div class="grupo">

            <label>
                4. Régimen Fiscal:
            </label>

            <input type="text"
            name="regimen"
            required>
        </div>

        <div class="grupo">

            <label>
                5. Uso de CFDI:
            </label>

            <input type="text"
            name="cfdi"
            required>
        </div>

        <input type="submit"
        value="Registrar"
        class="boton">

    </form>

    <div class="link">

        <input type="button"
        value="Ver Registros"
        class="boton" 
        onclick="window.location.href='/menu/crud_facturacion/mostrar.php'">

        <input type="button"
        value="Inicio"
        class="boton" 
        onclick="window.location.href='/menu/inicio.php'">

        <input type="button"
        value="Buscar"
        class="boton" 
        onclick="window.location.href='/menu/crud_facturacion/buscar.php'">

    </div>

</div>

</body>
</html>