<?php
require_once 'html/db.php';

$tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
$output = "";

foreach ($tables as $table) {
    $output .= "Table: $table\n";
    $columns = $pdo->query("DESCRIBE $table")->fetchAll(PDO::FETCH_ASSOC);
    foreach ($columns as $col) {
        $output .= "  " . $col['Field'] . " (" . $col['Type'] . ")\n";
    }
    $output .= "\n";
}

file_put_contents('schema_dump.txt', $output);
echo "Done.";
