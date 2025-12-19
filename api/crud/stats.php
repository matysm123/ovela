<?php
require_once '../../html/db.php';

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        $stats = [];
        
        // Count Schools
        $stmt = $pdo->query("SELECT COUNT(*) FROM schools");
        $stats['schools'] = $stmt->fetchColumn();

        // Count Teachers
        $stmt = $pdo->query("SELECT COUNT(*) FROM teachers");
        $stats['teachers'] = $stmt->fetchColumn();

        // Count Classes
        $stmt = $pdo->query("SELECT COUNT(*) FROM classes");
        $stats['classes'] = $stmt->fetchColumn();

        // Count Students
        $stmt = $pdo->query("SELECT COUNT(*) FROM students");
        $stats['students'] = $stmt->fetchColumn();

        echo json_encode($stats);
        break;

    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
        break;
}
