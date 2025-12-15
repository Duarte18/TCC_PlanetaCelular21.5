<?php
require "conexao.php";

$id = intval($_POST['id']);
$conn->query("DELETE FROM orcamentos WHERE id = $id");
echo "OK";
