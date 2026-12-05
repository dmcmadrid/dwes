<?php
declare(strict_types=1);

$asignaturas = ["Entorno Cliente", "Diseño de Interfaces"];

echo $asignaturas[0];

$asignaturas [] = "IPE2";

echo "<br>" . $asignaturas[2];

$asignaturas [5] = "Inglés II";

echo "<br> " . $asignaturas["5"];
echo "<br>";
echo "<br>";
echo "<br>";
echo "<br>";
foreach ($asignaturas as $a) {
    echo $a . "<br>";
}

echo "<br>";
echo "<br>";
echo "<br>";
echo count($asignaturas);
