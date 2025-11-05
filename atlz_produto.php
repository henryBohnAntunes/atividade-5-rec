<?php
require_once 'banco.php';
$id = $_GET['id'] ?? '';
$sql = "SELECT * FROM itens_padaria WHERE produto_id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$stmt->close();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? '';
    $nome = $_POST['nome'] ?? '';
    $categoria = $_POST['categoria'] ?? '';
    $valor = $_POST['preco'] ?? '';
    $quantidade = $_POST['estoque'] ?? '';
    $descricao = $_POST['descricao'] ?? '';
    $sql = "UPDATE itens_padaria SET titulo=?, categoria_ref=?, valor=?, quantidade=?, detalhes=? WHERE produto_id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('sidisi', $nome, $categoria, $valor, $quantidade, $descricao, $id);
    if ($stmt->execute()) {
        header('Location: listar.php?msg=atualizado');
        exit;
    } else {
        echo 'Erro ao atualizar.';
    }
    $stmt->close();
}
?>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atualizar Produto</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <form method="POST" action="update_produto.php">
        <input type="hidden" name="id" value="<?php echo $row['produto_id']; ?>">
        <label for="nome">Nome do Produto:</label>
        <input type="text" name="nome" value="<?php echo $row['titulo']; ?>" required>
        <label for="categoria">Categoria:</label>
        <input type="text" name="categoria" value="<?php echo $row['categoria_ref']; ?>" required>
        <label for="preco">Preço:</label>
        <input type="number" step="0.01" name="preco" value="<?php echo $row['valor']; ?>" required>
        <label for="estoque">Quantidade em Estoque:</label>
        <input type="number" name="estoque" value="<?php echo $row['quantidade']; ?>" required>
        <label for="descricao">Descrição:</label>
        <input type="text" name="descricao" value="<?php echo $row['detalhes']; ?>" required>
        <input type="submit" value="Atualizar Produto">
    </form>
    <a href="listar.php">Ver produtos cadastrados</a>
</body>
</html>