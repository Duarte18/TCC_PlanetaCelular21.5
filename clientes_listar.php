<?php
require_once "conexao.php";

$sql = "SELECT id, nome FROM usuarios ORDER BY nome ASC";
$result = $conn->query($sql);

$clientes = [];

while ($row = $result->fetch_assoc()) {
    $clientes[] = $row;
}

echo json_encode($clientes);