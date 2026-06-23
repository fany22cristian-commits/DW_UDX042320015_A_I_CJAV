<?php

session_start();

if(!isset($_SESSION['usuario'])){

    header("Location: /index.php");
    exit();

}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JINDO | Sistema Farmacéutico</title>
    <link rel="stylesheet" href="estilosmenu.css">
</head>
<body>

    <!-- ENCABEZADO -->
    <header class="navbar">

        <div class="logo">
            <img src="logo.jpg" alt="Logo JINDO">
        </div>

        <nav>
            <ul class="menu">
                <li><a href="#">Inicio</a></li>
                <li><a href="#">Nosotros</a></li>
                <li><a href="#">Servicios</a></li>
                <li><a href="/salir.php">Salir</a></li>
            </ul>
        </nav>

    </header>

    <!-- CONTENIDO -->
    <main class="contenedor">

        <h1 class="titulo">
            MENÚ DE SERVICIOS
        </h1>

        <section class="tarjetas">

            <!-- TARJETA 1 -->
            <div class="card">
                <img src="farmacia.jpg" alt="Farmacia">

                <div class="contenido-card">
                    <h2>Farmacia</h2>
                    <p>
                        Consulta medicamentos, existencias y ventas
                        dentro del sistema farmacéutico.
                    </p>

                    <a href="crud_medicamentos/farmacia.php" class="btn">
                        Entrar
                    </a>
                </div>
            </div>

            <!-- TARJETA 2 -->
            <div class="card">
                <img src="servicios.jpg" alt="Servicios médicos">

                <div class="contenido-card">
                    <h2>Servicios Médicos</h2>
                    <p>
                        Administra consultas, médicos y servicios
                        clínicos disponibles.
                    </p>

                    <a href="crud_servicios/servicios.php" class="btn">
                        Consultar
                    </a>
                </div>
            </div>

            <!-- TARJETA 3 -->
            <div class="card">
                <img src="facturacion.jpg" alt="Facturación">

                <div class="contenido-card">
                    <h2>Facturación</h2>
                    <p>
                        Genera tickets, facturas y controla
                        los movimientos de caja.
                    </p>

                    <a href="crud_facturacion/facturante.php" class="btn">
                        Facturar
                    </a>
                </div>
            </div>

            <!-- TARJETA 4 -->
            <div class="card">
                <img src="citas.jpg" alt="Citas médicas">

                <div class="contenido-card">
                    <h2>Citas</h2>
                    <p>
                        Agenda citas médicas y controla
                        el historial de pacientes.
                    </p>

                    <a href="#" class="btn">
                        Agendar
                    </a>
                </div>
            </div>

        </section>

    </main>

</body>
</html>