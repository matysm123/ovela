<?php
require_once '../../html/db.php';

$method = $_SERVER['REQUEST_METHOD'];
$input = json_decode(file_get_contents('php://input'), true);

switch ($method) {
    case 'GET':
        $stmt = $pdo->query("SELECT * FROM schools");
        echo json_encode($stmt->fetchAll());
        break;

    case 'POST':
        if (!isset($input['name'], $input['addr'], $input['type'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Missing fields']);
            exit;
        }
        $id = 'SCH-' . time(); // Simple ID generation
        $stmt = $pdo->prepare("INSERT INTO schools (id, name, address, type) VALUES (?, ?, ?, ?)");
        $stmt->execute([$id, $input['name'], $input['addr'], $input['type']]);
        echo json_encode(['id' => $id, 'message' => 'School created']);
        break;

    case 'PUT':
        if (!isset($input['id'], $input['name'], $input['addr'], $input['type'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Missing fields']);
            exit;
        }
        $stmt = $pdo->prepare("UPDATE schools SET name=?, address=?, type=? WHERE id=?");
        $stmt->execute([$input['name'], $input['addr'], $input['type'], $input['id']]);
        echo json_encode(['message' => 'School updated']);
        break;

    case 'DELETE':
        $id = $_GET['id'] ?? null;
        if (!$id) {
            http_response_code(400);
            echo json_encode(['error' => 'Missing ID']);
            exit;
        }
        $stmt = $pdo->prepare("DELETE FROM schools WHERE id=?");
        $stmt->execute([$id]);
        echo json_encode(['message' => 'School deleted']);
        break;

    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
        break;
}
