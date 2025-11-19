<?php
session_set_cookie_params(['path' => '/', 'samesite' => 'Lax']);
session_start(); 
// Ahora incluye la conexión PDO ($pdo)
include("conexion.php"); 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 1. Validar datos 
    if (!isset($_POST['username'], $_POST['nickname'], $_POST['password'], $_POST['password_confirm'])) {
        $_SESSION['error_modal'] = "❌ Faltan campos obligatorios.";
        header("Location: index.php");
        exit;
    }

    $username = trim($_POST['username']);
    $nickname = trim($_POST['nickname']);
    $password = $_POST['password'];
    $password_confirm = $_POST['password_confirm'];

    if (strlen($username) < 3) {
        $_SESSION['error_modal'] = "❌ El ID de usuario debe tener al menos 3 caracteres.";
        header("Location: index.php");
        exit;
    }

    if ($password !== $password_confirm) {
        $_SESSION['error_modal'] = "❌ Las contraseñas no coinciden.";
        header("Location: index.php");
        exit;
    }

    try {
        // 2. Comprobar si el usuario ya existe (con PDO)
        $stmt_check = $pdo->prepare("SELECT id FROM users WHERE username = ? LIMIT 1");
        $stmt_check->execute([$username]);
        $existing_user = $stmt_check->fetch();

        if ($existing_user) {
            $_SESSION['error_modal'] = "❌ El ID de usuario ya existe. Elige otro.";
            header("Location: index.php");
            exit;
        }

        // 3. Crear usuario (con PDO)
        $password_hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt_insert = $pdo->prepare("INSERT INTO users (username, nickname, password_hash) VALUES (?, ?, ?)");
        
        if ($stmt_insert->execute([$username, $nickname, $password_hash])) {
            // 4. INICIO DE SESIÓN AUTOMÁTICO
            $new_user_id = $pdo->lastInsertId(); // Usar lastInsertId() de PDO
            session_regenerate_id(true);
            $_SESSION['usuario'] = $username;
            $_SESSION['user_id'] = (int)$new_user_id; 

            // Mensaje de Éxito para el modal
            $_SESSION['success_modal'] = "✅ ¡Cuenta creada! Has iniciado sesión.";
            header("Location: index.php");
            exit;
        } else {
            $_SESSION['error_modal'] = "❌ Error al crear la cuenta. Intenta de nuevo.";
            header("Location: index.php");
            exit;
        }

    } catch (PDOException $e) {
        // Capturar cualquier error de la base de datos
        $_SESSION['error_modal'] = "❌ Error de base de datos. Intenta de nuevo.";
        header("Location: index.php");
        exit;
    }
}
// Si no es POST, redirigir
header("Location: index.php");
exit;
?>