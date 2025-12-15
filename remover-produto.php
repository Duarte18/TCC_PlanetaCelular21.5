<?php
require "conexao.php";

$id = $_POST['id'];

$sql = $conn->prepare("DELETE FROM produtos WHERE id=?");
$sql->bind_param("i", $id);
$sql->execute();

echo "ok";
