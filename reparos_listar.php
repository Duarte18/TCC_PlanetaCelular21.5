<?php
header("Content-Type: application/json");

$conn = new mysqli("localhost", "root", "", "site");
if ($conn->connect_error) {
    echo json_encode([]);
    exit;
}

$result = $conn->query("SELECT id, nome FROM defeitos ORDER BY nome ASC");

$reparos = [];
while ($row = $result->fetch_assoc()) {
    $reparos[] = $row;
}

echo json_encode($reparos);
