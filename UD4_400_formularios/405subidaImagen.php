<?php declare(strict_types=1);

// Tipos de archivo que se admiten (propiedad type del archivo subido)
$tiposImagen = ["image/jpeg", "image/png", "image/gif", "image/webp"];

$error = "";
$imagen = "";
$anchura = $_POST["anchura"] ?? "";
$altura = $_POST["altura"] ?? "";

if (isset($_POST["btnSubir"]) && $_POST["btnSubir"] == "Subir") {

    if ($anchura == "" || $altura == "") {
        $error = "Indica la anchura y la altura.";
    } elseif (!is_uploaded_file($_FILES["archivoEnviado"]["tmp_name"] ?? "")) {
        $error = "No se ha recibido ningún archivo.";
    } elseif (!in_array($_FILES["archivoEnviado"]["type"], $tiposImagen)) {
        $error = "El archivo no es una imagen (tipo " . $_FILES["archivoEnviado"]["type"] . "). Sube otro archivo.";
    } else {
        $nombre = $_FILES["archivoEnviado"]["name"];
        move_uploaded_file($_FILES["archivoEnviado"]["tmp_name"], "./uploads/{$nombre}");
        $imagen = "uploads/" . $nombre;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>405 Subida de imagen</title>
</head>
<body>
<h1>Subir una imagen</h1>

<?php if ($imagen != "") { ?>

    <p>Imagen subida con éxito:</p>
    <img src="<?= htmlspecialchars($imagen) ?>" width="<?= htmlspecialchars($anchura) ?>" height="<?= htmlspecialchars($altura) ?>" alt="Imagen subida">
    <p><a href="<?= $_SERVER["PHP_SELF"] ?>">Subir otra imagen</a></p>

<?php } else { ?>

    <?php
    if ($error != "") {
        echo "<p style='color:red'>$error</p>";
    }
    ?>
    <form action="<?= $_SERVER["PHP_SELF"] ?>" method="POST" enctype="multipart/form-data">
        <label for="archivo">Selecciona una imagen</label>
        <input type="file" id="archivo" name="archivoEnviado" accept="image/*">
        <br>
        <br>
        <label for="altura">Introduce la Altura</label>
        <input type="number" id="altura" name="altura" min="1" value="<?= htmlspecialchars($altura) ?>">
        <br>
        <br>
        <label for="anchura">Introduce la Anchura</label>
        <input type="number" id="anchura" name="anchura" min="1" value="<?= htmlspecialchars($anchura) ?>">
        <br>
        <br>
        <input type="submit" name="btnSubir" value="Subir">
    </form>

<?php } ?>
</body>
</html>
