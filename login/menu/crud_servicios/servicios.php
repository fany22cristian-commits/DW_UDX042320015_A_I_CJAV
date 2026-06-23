<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Médicos</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>

<div class="contenedor">

    <div class="logo">
        <img src="logo.jpg" alt="Logo">
    </div>

    <div class="titulo">
        Registro de Médicos
    </div>

    <form action="guardar.php"
    method="POST"
    class="formulario">

        <div class="grupo">

            <label>
                1. Nombre del Médico:
            </label>

            <input type="text"
            name="nombre"
            required>
        </div>

        <div class="grupo">

            <label>
                2. Número de Cédula Profesional:
            </label>

            <input type="text"
            name="cedula"
            required>
        </div>

        <div class="grupo">

            <label>
                3. Tipo de Especialidad:
            </label>

            <input type="text"
            name="especialidad"
            required>
        </div>

        <div class="grupo">

            <label>
                4. Órgano Certificador:
            </label>

            <input type="text"
            name="certifica"
            required>
        </div>

        <div class="grupo">

            <label>
                5. Tipo de Servicio Proporcionado:
            </label>

            <input type="text"
            name="servicios"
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
        onclick="window.location.href='/menu/crud_servicios/mostrar.php'">

        <input type="button"
        value="Inicio"
        class="boton"
        onclick="window.location.href='/menu/inicio.php'">

        <input type="button"
        value="Buscar"
        class="boton"
        onclick="window.location.href='/menu/crud_servicios/buscar.php'">

    </div>

</div>

</body>
</html>