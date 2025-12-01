<?php
require_once "../config.php";

if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_role'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}

$sql = "SELECT m.id, p.nome AS produto, m.tipo, m.quantidade, m.data_movimentacao, u.nome AS usuario
        FROM movimentacoes m
        JOIN produtos p ON m.produto_id = p.id
        JOIN usuarios u ON m.usuario_id = u.id
        ORDER BY m.data_movimentacao DESC";

$stmt = $pdo->query($sql);
$movimentacoes = $stmt->fetchAll(PDO::FETCH_ASSOC);

include '../templates/header.php';
?>

<h2>Movimentações de Estoque</h2>

<table border="1" cellpadding="5" cellspacing="0" style="margin-top:10px">
    <thead>
        <tr>
            <th>ID</th>
            <th>Produto</th>
            <th>Tipo</th>
            <th>Quantidade</th>
            <th>Data</th>
            <th>Usuário</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($movimentacoes as $m): ?>
        <tr>
            <td><?= $m['id'] ?></td>
            <td><?= htmlspecialchars($m['produto']) ?></td>
            <td><?= ucfirst($m['tipo']) ?></td>
            <td><?= $m['quantidade'] ?></td>
            <td><?= $m['data_movimentacao'] ?></td>
            <td><?= htmlspecialchars($m['usuario']) ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<p><a href="../admin/dashboard.php">Voltar ao painel administrativo</a></p>

<?php include '../templates/footer.php'; ?>