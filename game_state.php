<?php
// novela/PHP/game_state.php
header('Content-Type: application/json; charset=utf-8');
session_start();

if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
    echo json_encode(['estado' => 'no_iniciada']);
    exit;
}

// NO USES db.php - Usa la conexión central del portal
require_once __DIR__ . '/../pagina/conexion.php'; 

try {
    $userId = (int)$_SESSION['user_id'];

    // Buscar si existe un save para este usuario
    $stmt = $pdo->prepare('SELECT scene_id FROM saves WHERE user_id = :uid LIMIT 1');
    $stmt->execute([':uid' => $userId]);
    $row = $stmt->fetch();

    if ($row && $row['scene_id'] !== null && (int)$row['scene_id'] >= 1) {
    echo json_encode(['estado' => 'iniciada']);
} else {
    // Si no hay fila, o la escena es 1 (o null), es 'no_iniciada'
    echo json_encode(['estado' => 'no_iniciada']);
}

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['estado' => 'no_iniciada', 'error' => $e->getMessage()]);
}
?>