<?php declare(strict_types=1); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>404 Subida</title>
</head>
<body>
<?php
if (isset($_POST["btnSubir"]) && $_POST["btnSubir"] == "Subir") {

    // 1. Comprobar los dos campos numéricos
    $anchura = $_POST["anchura"] ?? "";
    $altura = $_POST["altura"] ?? "";

    if ($anchura == "" || $altura == "") {
        echo "<p>Faltan la anchura o la altura.</p>";
    } else {
        echo "<p>Anchura: " . htmlspecialchars($anchura) . "</p>";
        echo "<p>Altura: " . htmlspecialchars($altura) . "</p>";
    }

    // 2. Comprobar el archivo
    if (is_uploaded_file($_FILES["archivoEnviado"]["tmp_name"] ?? "")) {
        // subido con éxito → $_FILES es un array asociativo con los datos del archivo
        $nombre = $_FILES["archivoEnviado"]["name"];
        echo "<p>Nombre: " . htmlspecialchars($nombre) . "</p>";
        echo "<p>Tamaño: " . $_FILES["archivoEnviado"]["size"] . " bytes</p>";
        echo "<p>Tipo: " . $_FILES["archivoEnviado"]["type"] . "</p>";

        move_uploaded_file($_FILES["archivoEnviado"]["tmp_name"], "./uploads/{$nombre}");
        echo "<p>Archivo " . htmlspecialchars($nombre) . " subido con éxito</p>";
    } else {
        echo "<p>No se ha recibido ningún archivo.</p>";
    }
} else {
    echo "<p>No se ha enviado el formulario.</p>";
}
?>
<p><a href="404subida.html">Volver</a></p>
</body>
</html>
