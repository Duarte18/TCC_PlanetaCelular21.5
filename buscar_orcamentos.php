<?php
require "conexao.php";

$sql = "SELECT 
        o.id,
        mo.nome AS modelo,
        d.nome AS defeito,
        o.telefone,
        o.endereco,
        o.vlr_orcamento AS valor,
        DATE_FORMAT(o.data_orcamento, '%d/%m/%Y %H:%i') AS data
      FROM orcamentos o
      LEFT JOIN modelos mo ON o.id_modelo = mo.id
      LEFT JOIN defeitos d ON o.id_defeito = d.id
      ORDER BY o.id DESC";

$result = $conn->query($sql);

$orcamentos = [];

while($row = $result->fetch_assoc()){
  $orcamentos[] = $row;
}

echo json_encode($orcamentos);
