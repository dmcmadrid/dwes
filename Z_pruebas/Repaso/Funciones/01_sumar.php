<?php declare(strict_types=1); ?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Funciones</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

<?php

function sumarNotas(array $notas): int
{
    $suma = 0;
    foreach ($notas as $n) {
        $suma += $n;
    }
    return $suma;
}


$notas = [8, 10, 5];

echo "<p>" . "Suma: " . sumarNotas($notas) . "</p>";
?>


</body>
</html>




