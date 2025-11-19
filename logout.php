<?php
// Portal /pagina/logout.php

// --- ¡AÑADIR ESTA LÍNEA! ---
session_set_cookie_params(['path' => '/', 'samesite' => 'Lax']);
session_start();

// Vaciar todas las variables de sesión
$_SESSION = array();

// Destruir la sesión
session_destroy();

// Borrar la cookie de sesión del path raíz '/'
setcookie(session_name(), '', time() - 3600, '/');

// Redirigir al inicio
header("Location: index.php");
exit;
?>