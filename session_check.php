<?php
// Ruta: /PHP/session_check.php
header('Content-Type: application/json; charset=utf-8');

// 1. Iniciar la sesión (la misma del portal)
session_set_cookie_params(['path' => '/', 'samesite' => 'Lax']);
session_start();

// 2. Incluir la conexión del portal (que ahora crea $pdo)
// Se usa __DIR__ para una ruta más robusta
include_once __DIR__ . '/../pagina/conexion.php';

// 3. Comprobar la sesión del portal ('usuario') y la conexión PDO
if (isset($_SESSION['usuario']) && isset($pdo)) {
    
    $username = $_SESSION['usuario'];
    
    try {
        // 4. Consultar la tabla 'users' para obtener ID y nickname (con PDO)
        $stmt = $pdo->prepare("SELECT id, nickname FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch(); // Por defecto es FETCH_ASSOC
        
        if ($user) {

            // ¡CRÍTICO! Asegurarnos de que el user_id esté en la sesión
            // Esto soluciona el Problema #3 del diagnóstico
            $_SESSION['user_id'] = (int)$user['id'];
            
            // 5. Enviar la respuesta que auth.js espera
            echo json_encode([
                'logged' => true,
                'user_id' => (int)$user['id'],
                'username' => $username, // ID (texto)
                'nickname' => $user['nickname'] ? $user['nickname'] : $username // Nickname
            ]);
            exit; // Salir después de enviar la respuesta
        } else {
            // El usuario de la sesión no existe en la BD (raro, pero posible)
            unset($_SESSION['usuario']);
            unset($_SESSION['user_id']);
            echo json_encode(['logged' => false]);
            exit;
        }
    } catch (PDOException $e) {
        // Error de base de datos
        echo json_encode(['logged' => false, 'error' => $e->getMessage()]);
        exit;
    }
}

// No hay sesión del portal
echo json_encode(['logged' => false]);
?>