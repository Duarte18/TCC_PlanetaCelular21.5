<?php
require_once "conexao.php";
$result = $conn->query("SELECT id, nome, email, telefone, data_nascimento FROM usuarios ORDER BY id DESC");

$clientes = [];
while ($row = $result->fetch_assoc()) {
  $clientes[] = $row;
}
echo json_encode($clientes);
