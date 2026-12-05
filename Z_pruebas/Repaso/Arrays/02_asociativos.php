<?php
declare(strict_types=1);

$notas = ["Desarrollo en Entorno Cliente" => 10, "Desarrollo en Entorno Servidor" => 3, "Itinerario Personal para la Empleabilidad" => 2];

foreach ($notas as $a => $n) {
    echo "La nota de: " . $a;
    echo "<br>";

}

echo "<br>";
echo "La nota de Entorno Servidor es: " . $notas["Desarrollo en Entorno Servidor"];

echo "<br>";
echo "<br>";
echo "<br>";

$notas ["Inglés Profesional"] = 6;

echo "<br>";
foreach ($notas as $a => $n) {
    echo "La nota de: " . $a . " es: " . $n;
    echo "<br>";

}

$notas ["Desarrollo en Entorno Servidor"] = 8;

echo "<br>";
echo "<br>";
echo "<br>";


foreach ($notas as $a => $n) {
    echo "La nota de: " . $a . " es de: " . $n . "<br>";
}