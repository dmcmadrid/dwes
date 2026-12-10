<?php
declare(strict_types=1);

date_default_timezone_set('Europe/Madrid');

if (isset($_POST['enviar'])) {
    $usuario = trim($_POST['usuario']);
    $password = trim($_POST['password']);

    if (empty($usuario) || empty($password)) {
        $error = "Debes introducir un usuario y una contraseña";
        include "autenticacion.php";

    } elseif ($usuario == "admin" && $password == "admin") {

        $ultimaVisita = $_COOKIE['ultimaVisita'] ?? null;

        setcookie('ultimaVisita', (string) time(), time() + 30 * 24 * 3600);

        echo "<!DOCTYPE html>";
        echo "<html lang='es'><head><meta charset='UTF-8'><title>Registro</title></head><body>";
        echo "<h1>Hola, " . htmlspecialchars($usuario) . "</h1>";

        if ($ultimaVisita == null) {
            echo "<p>¡Bienvenido! Es tu primera visita.</p>";
        } else {
            echo "<p>Tu última visita fue el " . date('d/m/Y \a \l\a\s H:i:s', (int) $ultimaVisita) . "</p>";
        }

        echo "<a href='autenticacion.php'>Volver</a>";
        echo "</body></html>";

    } else {
        $error = "Usuario o contraseña no válidos";
        include "autenticacion.php";
    }
} else {
    include "autenticacion.php";
}
