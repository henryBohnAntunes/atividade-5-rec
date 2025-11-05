<?php
require_once 'banco.php';
$id = $_GET['id'] ?? '';
if ($id) {
    $sql = "SELECT * FROM itens_padaria WHERE produto_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $res = $stmt->get_result();
    $produto = $res->fetch_assoc();
    $stmt->close();
}
?>
<link rel="stylesheet" href="assets/style.css">
<?php
$sql = "SELECT * FROM itens_padaria";
$result = $conn->query($sql);
if ($result->num_rows > 0) {
    echo "<table border ='1'>
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Preço</th>
            <th>Descrição</th>
            <th>Ações</th>
        </tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['produto_id']}</td>
                <td>{$row['nome_produto']}</td>
                <td>R$ {$row['preco_produto']}</td>
                <td>{$row['descricao']}</td>
                <td>
                    <a href='update_produto.php?id={$row['produto_id']}'>Editar</a>
                    <a href='delete_produto.php?id={$row['produto_id']}'>Excluir</a>
                </td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "Nenhum produto cadastrado.";
}
$conn->close();
echo "<a href='create_produto.php'>Cadastrar novo Produto</a>";