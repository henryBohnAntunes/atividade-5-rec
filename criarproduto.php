<?php
require_once 'banco.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'] ?? '';
    $categoria = $_POST['categoria'] ?? '';
    $valor = $_POST['preco'] ?? '';
    $quantidade = $_POST['estoque'] ?? '';
    $descricao = $_POST['descricao'] ?? '';
    $sql = "INSERT INTO itens_padaria (titulo, categoria_ref, valor, quantidade, detalhes) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('sidis', $nome, $categoria, $valor, $quantidade, $descricao);
    if ($stmt->execute()) {
        header('Location: listar.php?msg=adicionado');
        exit;
    } else {
        echo 'Erro ao inserir.';
    }
    $stmt->close();
}
$sqlCat = "SELECT * FROM categorias_produtos";
$resCat = $conn->query($sqlCat);
?>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Produto</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <form method="POST" action="create_produto.php">
        <label for="nome">Nome do Produto:</label>
        <input type="text" name="nome" required>
        <label for="categoria">Categoria:</label>
        <select name="categoria" required>
            <?php while ($categoria = $resCat->fetch_assoc()): ?>
                <option value="<?= $categoria['id'] ?>"><?= $categoria['nome'] ?></option>
            <?php endwhile; ?>
        </select>
        <label for="preco">Preço:</label>
        <input type="number" step="0.01" name="preco" required>
        <label for="estoque">Quantidade em Estoque:</label>
        <input type="number" name="estoque" required>
        <label for="descricao">Descrição:</label>
        <input type="text" name="descricao" required>
        <input type="submit" value="Adicionar Produto">
    </form>
    <a href="listar.php">Ver produtos cadastrados</a>
</body>
</html>