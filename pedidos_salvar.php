<?php
require_once "conexao.php";
header("Content-Type: application/json; charset=UTF-8");

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // recebendo campos
    $id = $_POST["id"] ?? null;
    $status = $_POST["status"] ?? "";
    $previsao = $_POST["previsao_entrega"] ?? "";
    $mensagem = $_POST["mensagem"] ?? "";
    $telefone = $_POST["telefone"] ?? "";
    $endereco = $_POST["endereco"] ?? "";

    // EDITAR pedido existente
    if (!empty($id)) {

        $sql = "UPDATE pedidos SET 
                    status = ?, 
                    previsao_entrega = ?, 
                    mensagem = ?, 
                    telefone = ?, 
                    endereco = ?
                WHERE id = ?";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssssi", $status, $previsao, $mensagem, $telefone, $endereco, $id);

        if ($stmt->execute()) {
            echo json_encode(["success" => true, "message" => "Pedido atualizado com sucesso!"]);
        } else {
            echo json_encode(["success" => false, "message" => "Erro ao atualizar pedido: " . $conn->error]);
        }

        exit;
    }

    // Criar novo pedido (se quiser manter funcional)
    $id_cliente = $_POST["id_cliente"] ?? null;
    $id_modelo = $_POST["id_modelo"] ?? null;
    $id_reparo = $_POST["id_reparo"] ?? null;

    if (!$id_cliente || !$id_modelo || !$id_reparo) {
        echo json_encode(["success" => false, "message" => "Dados insuficientes para criar pedido."]);
        exit;
    }

    // gerar código aleatório
    $codigo_pedido = rand(100000000000000, 999999999999999);

    $sqlCreate = "INSERT INTO pedidos 
                    (id_cliente, id_modelo, id_reparo, status, previsao_entrega, mensagem, telefone, endereco, codigo_pedido)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sqlCreate);
    $stmt->bind_param(
        "iiissssss",
        $id_cliente,
        $id_modelo,
        $id_reparo,
        $status,
        $previsao,
        $mensagem,
        $telefone,
        $endereco,
        $codigo_pedido
    );

    if ($stmt->execute()) {
        echo json_encode(["success" => true, "message" => "Pedido criado com sucesso!"]);
    } else {
        echo json_encode(["success" => false, "message" => "Erro ao criar pedido: " . $conn->error]);
    }

} else {
    echo json_encode(["success" => false, "message" => "Método inválido!"]);
}

?>
