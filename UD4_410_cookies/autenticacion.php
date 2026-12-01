<?php declare(strict_types=1); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar sesión</title>
</head>
<body>
<h1>Iniciar sesión</h1>

<?php
// Si registro.php nos ha incluido con un error, lo mostramos
if (isset($error)) {
    echo "<p style='color:red'>" . $error . "</p>";
}
?>

<form action="registro.php" method="post">
    <label for="usuario">Nombre de usuario:</label><br>
    <input type="text" name="usuario" id="usuario"><br>

    <label for="password">Contraseña:</label><br>
    <input type="password" name="password" id="password"><br><br>

    <input type="submit" name="enviar" value="Iniciar sesión">
</form>
</body>
</html>
