<?php
require_once "conexao.php";

// Garante que sempre será número
$codigo = isset($_GET['codigo']) ? $_GET['codigo'] : '';

$sql = $conn->query("
    SELECT 
        p.id,
        p.codigo_pedido,
        u.nome AS nome_cliente,
        m.nome AS nome_modelo,
        d.nome AS nome_defeito,
        p.telefone,
        p.endereco,
        p.status,
        p.previsao_entrega,
        p.mensagem
    FROM pedidos p
    LEFT JOIN usuarios u ON u.id = p.id_cliente
    LEFT JOIN modelos m ON m.id = p.id_modelo
    LEFT JOIN defeitos d ON d.id = p.id_reparo
    WHERE p.codigo_pedido = '$codigo'
");

if ($sql && $sql->num_rows > 0) {
    echo json_encode($sql->fetch_assoc());
} else {
    echo json_encode(null);
}
?>
