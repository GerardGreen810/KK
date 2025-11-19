<?php
session_set_cookie_params(['path' => '/', 'samesite' => 'Lax']);
session_start(); 
// $pdo se define en este archivo
include("conexion.php");

// 1. Verificar si el usuario ha iniciado sesión
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 2. Obtener el nuevo nickname y el ID (validar)
    $new_nickname = isset($_POST['new_nickname']) ? trim($_POST['new_nickname']) : '';
    $user_id = (int)$_SESSION['user_id'];

    if (empty($new_nickname)) {
        // *** Ahora usa error_modal ***
        $_SESSION['error_modal'] = " El Nickname no puede estar vacío.";
        header("Location: index.php");
        exit;
    }

    // 3. Actualizar con PDO y sentencia preparada
    try {
        $stmt = $pdo->prepare("UPDATE users SET nickname = ? WHERE id = ?");
        
        if ($stmt->execute([$new_nickname, $user_id])) {
            // *** AHORA USA success_modal ***
            $_SESSION['success_modal'] = " Nickname actualizado correctamente a " . htmlspecialchars($new_nickname) . ".";
            header("Location: index.php");
            exit;
        } else {
            // *** Ahora usa error_modal ***
            $_SESSION['error_modal'] = " Error al actualizar el Nickname. Intenta de nuevo.";
            header("Location: index.php");
            exit;
        }

    } catch (PDOException $e) {
        // Capturar cualquier error de la base de datos
        // *** Ahora usa error_modal ***
        $_SESSION['error_modal'] = " Error de base de datos al actualizar el Nickname. Intenta de nuevo.";
        // Para depuración: $_SESSION['error_modal'] = "Error: " . $e->getMessage();
        header("Location: index.php");
        exit;
    }
}

// Si no es POST, redirigir
header("Location: index.php");
exit;
?>