<?php declare(strict_types=1); ?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>

<?php

$alumno ["nombre"] = "Denis";
$alumno ["notas"] = ["DWES" => 8, "DWEC" => 10];


echo "<h1>" . $alumno["nombre"] . " </h1> tiene un " . $alumno["notas"]["DWES"] . " en DWES";

echo "<br>";
echo "<br>";
echo "<br>";

foreach ($alumno["notas"] as $asignatura => $nota) {

    echo "<p>" . $alumno ["nombre"] . " tiene un " . $nota . " en " . $asignatura . "<br> </p>";

}

?>

</body>

</html>

