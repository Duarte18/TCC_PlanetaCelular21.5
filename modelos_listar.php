<?php
header("Content-Type: application/json");

$conn = new mysqli("localhost", "root", "", "site");
if ($conn->connect_error) {
    echo json_encode([]);
    exit;
}

$result = $conn->query("SELECT id, nome FROM modelos ORDER BY nome ASC");

$modelos = [];
while ($row = $result->fetch_assoc()) {
    $modelos[] = $row;
}

echo json_encode($modelos);
