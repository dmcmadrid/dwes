<?php declare(strict_types=1);

// Valores posibles (los mismos que en el formulario)
$sexosValidos = ["Hombre", "Mujer", "Otro"];
$aficionesValidas = ["Leer", "Deporte", "Música", "Viajar", "Videojuegos"];
$menusValidos = ["Paella", "Cocido", "Tortilla", "Lentejas", "Pizza"];

// Se usa GET para poder probar datos erróneos escribiéndolos en la URL
$nombre = $_GET["nombre"] ?? "";
$email = $_GET["email"] ?? "";
$url = $_GET["url"] ?? "";
$sexo = $_GET["sexo"] ?? "";
$convivientes = $_GET["convivientes"] ?? "";
$aficiones = $_GET["aficiones"] ?? [];
$menu = $_GET["menu"] ?? [];

$errores = [];
$enviado = isset($_GET["btnEnviar"]);

if ($enviado) {
    // Nombre: obligatorio
    if (trim($nombre) == "") {
        $errores[] = "El nombre es obligatorio.";
    }
    // Email: formato correcto
    if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $errores[] = "El email no tiene un formato válido.";
    }
    // URL: formato correcto
    if (filter_var($url, FILTER_VALIDATE_URL) === false) {
        $errores[] = "La URL no tiene un formato válido.";
    }
    // Sexo: uno de los valores posibles
    if (!in_array($sexo, $sexosValidos)) {
        $errores[] = "Elige un sexo de la lista.";
    }
    // Convivientes: número entero entre 0 y 20
    if (filter_var($convivientes, FILTER_VALIDATE_INT, ["options" => ["min_range" => 0, "max_range" => 20]]) === false) {
        $errores[] = "El número de convivientes debe ser un entero entre 0 y 20.";
    }
    // Aficiones: tiene que ser un array y cada valor tiene que ser uno de los posibles
    if (!is_array($aficiones) || count($aficiones) == 0) {
        $errores[] = "Marca al menos una afición.";
        $aficiones = [];
    } else {
        foreach ($aficiones as $aficion) {
            if (!in_array($aficion, $aficionesValidas)) {
                $errores[] = "La afición " . htmlspecialchars((string)$aficion) . " no es válida.";
            }
        }
    }
    // Menú: igual que las aficiones
    if (!is_array($menu) || count($menu) == 0) {
        $errores[] = "Elige al menos un menú.";
        $menu = [];
    } else {
        foreach ($menu as $plato) {
            if (!in_array($plato, $menusValidos)) {
                $errores[] = "El menú " . htmlspecialchars((string)$plato) . " no es válido.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>403 Validación</title>
</head>
<body>
<h1>Formulario con validación</h1>

<?php if ($enviado && count($errores) == 0) { ?>

    <h2>Datos correctos</h2>
    <table border="1">
        <tr><th>Nombre y apellidos</th><td><?= htmlspecialchars($nombre) ?></td></tr>
        <tr><th>Email</th><td><?= htmlspecialchars($email) ?></td></tr>
        <tr><th>URL página personal</th><td><?= htmlspecialchars($url) ?></td></tr>
        <tr><th>Sexo</th><td><?= htmlspecialchars($sexo) ?></td></tr>
        <tr><th>Convivientes</th><td><?= htmlspecialchars($convivientes) ?></td></tr>
        <tr><th>Aficiones</th><td><?= htmlspecialchars(implode(", ", $aficiones)) ?></td></tr>
        <tr><th>Menú favorito</th><td><?= htmlspecialchars(implode(", ", $menu)) ?></td></tr>
    </table>
    <p><a href="<?= $_SERVER["PHP_SELF"] ?>">Volver a empezar</a></p>

<?php } else { ?>

    <?php
    // Si se ha enviado y hay errores, se muestran todos
    if (count($errores) > 0) {
        echo "<ul style='color:red'>";
        foreach ($errores as $error) {
            echo "<li>$error</li>";
        }
        echo "</ul>";
    }
    ?>

    <form action="<?= $_SERVER["PHP_SELF"] ?>" method="GET">
        <p>
            <label for="nombre">Nombre y apellidos</label>
            <input type="text" id="nombre" name="nombre" required value="<?= htmlspecialchars($nombre) ?>">
        </p>
        <p>
            <label for="email">Email</label>
            <input type="email" id="email" name="email" required value="<?= htmlspecialchars($email) ?>">
        </p>
        <p>
            <label for="url">URL página personal</label>
            <input type="url" id="url" name="url" required value="<?= htmlspecialchars($url) ?>">
        </p>
        <p>
            Sexo:
            <?php
            foreach ($sexosValidos as $valor) {
                $marcado = ($sexo == $valor) ? "checked" : "";
                echo "<input type='radio' id='$valor' name='sexo' value='$valor' required $marcado>";
                echo "<label for='$valor'>$valor</label> ";
            }
            ?>
        </p>
        <p>
            <label for="convivientes">Número de convivientes en el domicilio</label>
            <input type="number" id="convivientes" name="convivientes" min="0" max="20" required value="<?= htmlspecialchars($convivientes) ?>">
        </p>
        <p>
            Aficiones:
            <?php
            foreach ($aficionesValidas as $valor) {
                $marcado = in_array($valor, $aficiones) ? "checked" : "";
                echo "<input type='checkbox' id='$valor' name='aficiones[]' value='$valor' $marcado>";
                echo "<label for='$valor'>$valor</label> ";
            }
            ?>
        </p>
        <p>
            <label for="menu">Menú favorito</label><br>
            <select id="menu" name="menu[]" multiple size="5" required>
                <?php
                foreach ($menusValidos as $valor) {
                    $marcado = in_array($valor, $menu) ? "selected" : "";
                    echo "<option value='$valor' $marcado>$valor</option>";
                }
                ?>
            </select>
        </p>
        <p>
            <input type="submit" name="btnEnviar" value="Enviar">
        </p>
    </form>

<?php } ?>
</body>
</html>
