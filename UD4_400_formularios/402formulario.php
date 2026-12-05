<?php declare(strict_types=1); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>402 Resumen</title>
</head>
<body>
<h1>Resumen de los datos</h1>
<?php
// ?? → si el campo no ha llegado, valor por defecto
$nombre = $_POST["nombre"] ?? "";
$email = $_POST["email"] ?? "";
$url = $_POST["url"] ?? "";
$sexo = $_POST["sexo"] ?? "";
$convivientes = $_POST["convivientes"] ?? "";
$aficiones = $_POST["aficiones"] ?? [];
$menu = $_POST["menu"] ?? [];
?>
<table border="1">
    <tr>
        <th>Nombre y apellidos</th>
        <td><?= htmlspecialchars($nombre) ?></td>
    </tr>
    <tr>
        <th>Email</th>
        <td><?= htmlspecialchars($email) ?></td>
    </tr>
    <tr>
        <th>URL página personal</th>
        <td><?= htmlspecialchars($url) ?></td>
    </tr>
    <tr>
        <th>Sexo</th>
        <td><?= htmlspecialchars($sexo) ?></td>
    </tr>
    <tr>
        <th>Convivientes</th>
        <td><?= htmlspecialchars($convivientes) ?></td>
    </tr>
    <tr>
        <th>Aficiones</th>
        <td>
            <?php
            foreach ($aficiones as $aficion) {
                echo htmlspecialchars($aficion) . "<br>";
            }
            ?>
        </td>
    </tr>
    <tr>
        <th>Menú favorito</th>
        <td>
            <?php
            foreach ($menu as $plato) {
                echo htmlspecialchars($plato) . "<br>";
            }
            ?>
        </td>
    </tr>
</table>
<p><a href="402formulario.html">Volver al formulario</a></p>
</body>
</html>
