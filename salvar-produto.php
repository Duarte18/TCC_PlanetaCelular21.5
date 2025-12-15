<?php
require_once "conexao.php";
header("Content-Type: application/json; charset=UTF-8");

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // se os dados vierem via FormData (com imagem)
    $id = $_POST["id"] ?? null;
    $nome = $_POST["nome"] ?? "";
    $status = $_POST["status"] ?? "";
    $categoria = $_POST["categoria"] ?? "";
    $valor = $_POST["valor"] ?? "";
    $acao = $_POST["acao"] ?? "";

    // --- BLOCO DE EDIÇÃO (UPDATE) ---
    if ($acao === "editar" && $id) {
        if (isset($_FILES["imagem"]) && $_FILES["imagem"]["error"] === UPLOAD_ERR_OK) {
            $imagem = "uploads/" . basename($_FILES["imagem"]["name"]);
            move_uploaded_file($_FILES["imagem"]["tmp_name"], $imagem);

            $stmt = $conn->prepare("UPDATE produtos SET nome=?, status=?, categoria=?, valor=?, imagem=? WHERE id=?");
            $stmt->bind_param("sssdsi", $nome, $status, $categoria, $valor, $imagem, $id);
        } else {
            // mantém imagem antiga
            $stmt = $conn->prepare("UPDATE produtos SET nome=?, status=?, categoria=?, valor=? WHERE id=?");
            $stmt->bind_param("sssdi", $nome, $status, $categoria, $valor, $id);
        }

        $ok = $stmt->execute();
        echo json_encode([
            "success" => $ok,
            "message" => $ok ? "Produto atualizado." : "Erro ao atualizar produto."
        ]);
        exit;
    }

    // --- BLOCO DE INSERÇÃO (NOVO PRODUTO) ---
    if (isset($_FILES["imagem"]) && $_FILES["imagem"]["error"] === UPLOAD_ERR_OK) {
        $imagem = "uploads/" . basename($_FILES["imagem"]["name"]);
        move_uploaded_file($_FILES["imagem"]["tmp_name"], $imagem);

        $stmt = $conn->prepare("INSERT INTO produtos (nome, status, categoria, valor, imagem) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssds", $nome, $status, $categoria, $valor, $imagem);
        $ok = $stmt->execute();

        echo json_encode([
            "success" => $ok,
            "message" => $ok ? "Produto cadastrado com sucesso!" : "Erro ao cadastrar produto."
        ]);
        exit;
    }

    echo json_encode(["success" => false, "message" => "Nenhuma imagem enviada."]);
}
?>
