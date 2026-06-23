<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio de Sesión</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>

<div class="login-container">

<center>

<img src="logo.jpg" width="200" height="80">

<h1>Iniciar Sesión</h1>

<form action="validar.php" method="POST">

    <input type="text"
           name="username"
           placeholder="Correo electrónico"
           required>

    <input type="password"
           name="password"
           placeholder="Tu contraseña"
           required>

    <button type="submit">Entrar</button>

    

</form>

</center>

</div>

</body>
</html>