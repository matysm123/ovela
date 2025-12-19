<?php
require_once '../../html/db.php';

$method = $_SERVER['REQUEST_METHOD'];
$input = json_decode(file_get_contents('php://input'), true);

switch ($method) {
    case 'GET':
        $studentId = $_GET['student_id'] ?? null;
        if ($studentId) {
            $stmt = $pdo->prepare("SELECT * FROM attendance WHERE student_id = ? ORDER BY date DESC, arrival_time DESC");
            $stmt->execute([$studentId]);
            echo json_encode($stmt->fetchAll());
        } else {
             // Return all attendance if need be, or perhaps empty
             echo json_encode([]);
        }
        break;

    case 'POST':
        if (!isset($input['student_id'], $input['status'], $input['date'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Missing fields']);
            exit;
        }
        $id = 'ATT-' . time() . '-' . rand(100, 999);
        $arrivalTime = $input['arrival_time'] ?? null;

        $stmt = $pdo->prepare("INSERT INTO attendance (id, student_id, date, status, arrival_time) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$id, $input['student_id'], $input['date'], $input['status'], $arrivalTime]);
        echo json_encode(['id' => $id, 'message' => 'Attendance recorded']);
        break;

    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
        break;
}
