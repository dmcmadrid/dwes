<?php declare(strict_types=1); ?>

<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-wi
          dth, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Resumen Examen</title>
    <link rel="stylesheet" href="../Arrays/estilos.css">
</head>
<body>

<?php
//Si en $conectores todavía no existe la caja del conector de esta fila,
//créala con el valor ["cantidad" => 0, "minutos" => 0].
$recargas = [
        ["conector" => "Tipo 2", "minutos" => 30],
        ["conector" => "CHAdeMO", "minutos" => 40],
        ["conector" => "CCS2", "minutos" => 20],
        ["conector" => "Tipo 2", "minutos" => 45],
        ["conector" => "CHAdeMO", "minutos" => 40],
        ["conector" => "CCS2", "minutos" => 15],
        ["conector" => "Tipo 2", "minutos" => 25],
        ["conector" => "CCS2", "minutos" => 45]
];


function resumirRecargas(array $recargas): array
{

    $conectores = [];
    foreach ($recargas as $r) {
        if (!isset ($conectores [$r["conector"]])) {
            $conectores = ["conector" => $r["conector"], "cantidad" => 0, "minutos" => 0];
            $conectores ["cantidad"]++;
            $conectores ["minutos"] += $r["minutos"];
        }

    }


    return $resultado = [];
}

$resultado = resumirRecargas($recargas);

?>

</body>
</html>
