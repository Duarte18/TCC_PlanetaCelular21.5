<?php
require_once "conexao.php";

$sql = "SELECT 
            p.*,
            u.nome AS nome_cliente,
            m.nome as nome_modelo,
            d.nome as nome_defeito
        FROM pedidos p
        LEFT JOIN usuarios u ON u.id = p.id_cliente
        left join modelos m on m.id = p.id_modelo
        left join defeitos d on d.id = p.id_reparo
        ORDER BY p.id DESC";

$result = $conn->query($sql);

$pedidos = [];

while ($row = $result->fetch_assoc()) {
    $pedidos[] = $row;
}

echo json_encode($pedidos);
?>
