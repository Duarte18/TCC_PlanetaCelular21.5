<?php
require "conexao.php";

$id = intval($_POST['id']);

$sql = "SELECT * FROM orcamentos WHERE id = $id";
$result = $conn->query($sql);
$orc = $result->fetch_assoc();

if (!$orc) {
  echo "ERRO";
  exit;
}

$sql = "INSERT INTO pedidos 
        (id_cliente, id_modelo, id_reparo, telefone, endereco, status, previsao_entrega, valor, mensagem)
        VALUES (?, , ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);

$status = "Aprovado";
$previsao = "A definir";
$msg = "Pedido Aceito! Aguardando atualização";

$stmt->bind_param(
  "iiisssss",                 
  $orc["id_cliente"],        
  $orc["id"],                
  $orc["id_modelo"],         
  $orc["id_defeito"],        
  $orc ["telefone"],
  $orc ["endereco"],
  $status,                   
  $previsao,        
  $orc ["valor"],        
  $msg                      
);

$stmt->execute();

if ($stmt->error) {
  echo "Erro SQL: " . $stmt->error;
  exit;
}

$conn->query("DELETE FROM orcamentos WHERE id = $id");

echo "OK";
