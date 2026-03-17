<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';

header('Content-Type: application/json');

$session_id = session_id();

$db->query("SELECT COALESCE(SUM(quantity), 0) as total FROM cart WHERE session_id = :session_id");
$db->bind(':session_id', $session_id);
$result = $db->single();
$count = $result['total'] ?? 0;

echo json_encode(['count' => (int)$count]);
