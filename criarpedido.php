<?php
require_once 'banco.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $produto = $_POST['produto'] ?? '';
    $quantidade = $_POST['quantidade'] ?? '';
    $sql = "INSERT INTO pedidos (produto_id, quantidade) VALUES (?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('ii', $produto, $quantidade);
    if ($stmt->execute()) {
        header('Location: listar.php?msg=pedido');
        exit;
    } else {
        echo 'Erro ao criar pedido.';
    }
    $stmt->close();
}

$sqlProd = "SELECT * FROM itens_padaria";
$resProd = $conn->query($sqlProd);
?>