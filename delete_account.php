<?php
session_set_cookie_params(['path' => '/', 'samesite' => 'Lax']);
session_start(); 
// $pdo se define en este archivo
include("conexion.php"); 

// 1. Verificar si el usuario ha iniciado sesión
if (!isset($_SESSION['user_id'], $_SESSION['usuario'])) {
    header("Location: index.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!isset($_POST['password'])) {
        header("Location: index.php");
        exit;
    }

    $password = $_POST['password'];
    $user_id = (int)$_SESSION['user_id'];
    $username = $_SESSION['usuario'];

    try {
        // 2. Obtener el hash de la contraseña del usuario logueado (con PDO)
        $stmt = $pdo->prepare("SELECT password_hash FROM users WHERE id = ? AND username = ?");
        $stmt->execute([$user_id, $username]);
        $user = $stmt->fetch(); // Usar fetch()

        if ($user) {
            // 3. Verificar si la contraseña es correcta
            if (password_verify($password, $user['password_hash'])) {
                
                // Contraseña correcta: Eliminar la cuenta (con PDO)
                $stmt_delete = $pdo->prepare("DELETE FROM users WHERE id = ?");
                $stmt_delete->execute([$user_id]);

                // Destruir la sesión
                session_unset();
                session_destroy();
                session_start(); // Iniciar una nueva sesión para el mensaje
                
                // *** AHORA USA success_modal ***
                $_SESSION['success_modal'] = " Tu cuenta ha sido eliminada permanentemente. ¡Lamentamos verte partir!";
                header("Location: index.php");
                exit;
                
            } else {
                // Contraseña incorrecta
                // *** AHORA USA error_modal ***
                $_SESSION['error_modal'] = " Contraseña incorrecta. No se eliminó la cuenta.";
                header("Location: index.php");
                exit;
            }
        } else {
            // No se encontró al usuario (esto no debería pasar si la sesión está activa)
            // *** AHORA USA error_modal ***
            $_SESSION['error_modal'] = " Error al verificar la cuenta.";
            header("Location: index.php");
            exit;
        }

    } catch (PDOException $e) {
        // Capturar cualquier error de la base de datos
        // *** AHORA USA error_modal ***
        $_SESSION['error_modal'] = " Error de base de datos. Intenta de nuevo.";
        // Para depuración: $_SESSION['error_modal'] = "Error: " . $e->getMessage();
        header("Location: index.php");
        exit;
    }
}

// Si no es POST, redirigir
header("Location: index.php");
exit;
?>