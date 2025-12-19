<?php
// CORS (needed if origin/port differs)
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

// Preflight request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Allow POST only
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(400);
    echo "POST only";
    exit;
}

require_once "db.php";

// Read JSON body
$data = json_decode(file_get_contents("php://input"), true);

// Debug helper (optional)
// var_dump($data); exit;

if (!isset($data['name'], $data['addr'], $data['type'])) {
    http_response_code(400);
    echo "Missing fields";
    exit;
}

$name = trim($data['name']);
$addr = trim($data['addr']);
$type = trim($data['type']);

$stmt = $pdo->prepare(
    "INSERT INTO schools (name, address, type) VALUES (?, ?, ?)"
);
$stmt->execute([$name, $addr, $type]);

$id = $pdo->lastInsertId();

// Return the inserted school
echo json_encode([
    "id"   => $id,
    "name" => $name,
    "addr" => $addr,
    "type" => $type
]);