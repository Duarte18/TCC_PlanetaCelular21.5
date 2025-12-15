<?php
require_once "conexao.php";
$id = intval($_GET["id"]);
$conn->query("DELETE FROM clientes WHERE id = $id");
echo json_encode(["success" => true, "message" => "Cliente excluído."]);
