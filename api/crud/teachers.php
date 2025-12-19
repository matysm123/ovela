<?php
require_once '../../html/db.php';

$method = $_SERVER['REQUEST_METHOD'];
$input = json_decode(file_get_contents('php://input'), true);

switch ($method) {
    case 'GET':
        $schoolId = $_GET['school_id'] ?? null;
        if ($schoolId) {
            $stmt = $pdo->prepare("SELECT * FROM teachers WHERE school_id = ?");
            $stmt->execute([$schoolId]);
        } else {
            $stmt = $pdo->query("SELECT * FROM teachers");
        }
        echo json_encode($stmt->fetchAll());
        break;

    case 'POST':
        if (!isset($input['school_id'], $input['first_name'], $input['last_name'], $input['email'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Missing fields']);
            exit;
        }
        $id = 'TCH-' . time();
        $stmt = $pdo->prepare("INSERT INTO teachers (id, school_id, first_name, last_name, email) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$id, $input['school_id'], $input['first_name'], $input['last_name'], $input['email']]);
        echo json_encode(['id' => $id, 'message' => 'Teacher created']);
        break;

    case 'DELETE':
        $id = $_GET['id'] ?? null;
        if (!$id) {
            http_response_code(400);
            echo json_encode(['error' => 'Missing ID']);
            exit;
        }
        $stmt = $pdo->prepare("DELETE FROM teachers WHERE id=?");
        $stmt->execute([$id]);
        echo json_encode(['message' => 'Teacher deleted']);
        break;

    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
        break;
}
