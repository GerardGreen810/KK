<?php
session_set_cookie_params(['path' => '/', 'samesite' => 'Lax']);
session_start(); 
// Ahora incluye la conexión PDO ($pdo)
include("conexion.php");

// 1. Mensaje de error genérico (Ahora usa 'error_modal' para el modal flotante)
$_SESSION['error_modal'] = "❌ Usuario o contraseña incorrectos.";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!isset($_POST['username'], $_POST['password'])) {
        header("Location: index.php");
        exit;
    }

    $username = $_POST['username'];
    $password = $_POST['password'];

    try {
        // Usar sentencias preparadas (con PDO)
        $stmt = $pdo->prepare("SELECT id, username, password_hash FROM users WHERE username = ? LIMIT 1");
        $stmt->execute([$username]);
        $user = $stmt->fetch(); 

        if ($user) {
            // Verificar la contraseña
            if (password_verify($password, $user['password_hash'])) {
                // Éxito: Iniciar sesión
                session_regenerate_id(true);
                $_SESSION['usuario'] = $user['username'];
                $_SESSION['user_id'] = (int)$user['id']; 

                // Limpiar el mensaje de error del modal si el login fue exitoso
                unset($_SESSION['error_modal']); 
                
                header("Location: index.php");
                exit;
            }
        }
    } catch (PDOException $e) {
        // Si falla la BD
        $_SESSION['error_modal'] = "❌ Error de conexión a la base de datos. Intenta más tarde.";
        header("Location: index.php");
        exit;
    }
}
// Si el login falla, la sesión con $_SESSION['error_modal'] se mantiene y redirige a index.php
header("Location: index.php");
exit;
?>