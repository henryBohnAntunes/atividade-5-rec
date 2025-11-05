<?php
require_once 'banco.php';
?>
<link rel="stylesheet" href="assets/style.css">
<?php
$id = $_GET['id'] ?? '';
if ($id) {
    $sql = "DELETE FROM itens_padaria WHERE produto_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $stmt->close();
}
header('Location: listar.php?msg=removido');
exit;
?>