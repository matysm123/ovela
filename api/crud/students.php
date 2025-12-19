<?php
require_once '../../html/db.php';

$method = $_SERVER['REQUEST_METHOD'];
$input = json_decode(file_get_contents('php://input'), true);

switch ($method) {
    case 'GET':
        $classId = $_GET['class_id'] ?? null;
        if ($classId) {
            $stmt = $pdo->prepare("SELECT * FROM students WHERE class_id = ?");
            $stmt->execute([$classId]);
        } else {
            $stmt = $pdo->query("SELECT * FROM students");
        }
        echo json_encode($stmt->fetchAll());
        break;

    case 'POST':
        if (!isset($input['class_id'], $input['first_name'], $input['last_name'], $input['gender'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Missing fields']);
            exit;
        }
        $id = 'CHD-' . time();
        $email = $input['email'] ?? '';
        $birthDate = $input['birth_date'] ?? null;
        $schoolLevel = $input['school_level'] ?? '';
        
        $stmt = $pdo->prepare("INSERT INTO students (id, class_id, first_name, last_name, gender, birth_date, school_level, email) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$id, $input['class_id'], $input['first_name'], $input['last_name'], $input['gender'], $birthDate, $schoolLevel, $email]);
        echo json_encode(['id' => $id, 'message' => 'Student created']);
        break;

    case 'DELETE':
        $id = $_GET['id'] ?? null;
        if (!$id) {
            http_response_code(400);
            echo json_encode(['error' => 'Missing ID']);
            exit;
        }
        $stmt = $pdo->prepare("DELETE FROM students WHERE id=?");
        $stmt->execute([$id]);
        echo json_encode(['message' => 'Student deleted']);
        break;

    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
        break;
}
