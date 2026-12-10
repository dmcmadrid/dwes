<?php declare(strict_types=1); ?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Función Devuelve Array</title>
    <link rel="stylesheet" href="../Arrays/estilos.css">
</head>
<body>

<?php

function resumenNotas(array $notas): array
{
    $resultado = ["cantidad" => count($notas)];
    $sumando = 0;
    foreach ($notas as $n) {
        $sumando += $n;
    }
    $resultado ["suma"] = $sumando;

    return $resultado;
}

$notas = [8, 10, 5];
$resumen = resumenNotas($notas);

foreach ($resumen as $clave => $valor) {
    echo $clave . ": " . $valor . "<br>";
}


?>
</body>

</html>
