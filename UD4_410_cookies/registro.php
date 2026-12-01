<?php
declare(strict_types=1);

// Para que date() muestre la hora de Madrid y no la del servidor
date_default_timezone_set('Europe/Madrid');

// 1. ¿Viene del formulario? Si no, mostramos el login
if (isset($_POST['enviar'])) {
    $usuario = trim($_POST['usuario']);
    $password = trim($_POST['password']);

    // 2. Validamos que ha rellenado los dos campos
    if (empty($usuario) || empty($password)) {
        $error = "Debes introducir un usuario y una contraseña";
        include "autenticacion.php";

    // 3. Comprobamos usuario y contraseña (como en la diapositiva 29)
    } elseif ($usuario == "admin" && $password == "admin") {

        // 4. LEER la cookie antigua ANTES de pisarla
        //    Si no existe (primera visita), queda en null
        $ultimaVisita = $_COOKIE['ultimaVisita'] ?? null;

        // 5. GUARDAR el instante actual. Va antes de cualquier echo.
        //    time() devuelve un int y setcookie pide un string (strict_types)
        //    Caduca en 30 días
        setcookie('ultimaVisita', (string) time(), time() + 30 * 24 * 3600);

        // 6. Ahora ya podemos mostrar la página
        echo "<!DOCTYPE html>";
        echo "<html lang='es'><head><meta charset='UTF-8'><title>Registro</title></head><body>";
        echo "<h1>Hola, " . htmlspecialchars($usuario) . "</h1>";

        if ($ultimaVisita == null) {
            echo "<p>¡Bienvenido! Es tu primera visita.</p>";
        } else {
            // La cookie llega como string: la pasamos a int para date()
            echo "<p>Tu última visita fue el " . date('d/m/Y \a \l\a\s H:i:s', (int) $ultimaVisita) . "</p>";
        }

        echo "<a href='autenticacion.php'>Volver</a>";
        echo "</body></html>";

    // 7. Usuario o contraseña incorrectos
    } else {
        $error = "Usuario o contraseña no válidos";
        include "autenticacion.php";
    }
} else {
    include "autenticacion.php";
}
