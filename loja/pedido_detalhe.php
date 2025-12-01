<?php
require_once "../config.php";
include '../templates/header.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_role'] !== 'cliente') {
    header("Location: ../index.php");
    exit;
}

$pedido_id = intval($_GET['id'] ?? 0);
if (!$pedido_id) {
    header("Location: meus_pedidos.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM pedidos WHERE id = ? AND usuario_id = ?");
$stmt->execute([$pedido_id, $_SESSION['usuario_id']]);
$pedido = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$pedido) {
    echo "Pedido não encontrado.";
    include '../templates/footer.php';
    exit;
}

$stmt2 = $pdo->prepare("
    SELECT ip.quantidade, ip.preco_unitario, p.nome
    FROM itens_pedido ip
    JOIN produtos p ON ip.produto_id = p.id
    WHERE ip.pedido_id = ?
");
$stmt2->execute([$pedido_id]);
$itens = $stmt2->fetchAll(PDO::FETCH_ASSOC);
?>

<h1>Detalhes do Pedido #<?= $pedido['id'] ?></h1>
<p><a href="meus_pedidos.php">Voltar para Meus Pedidos</a></p>

<p>Data: <?= $pedido['data_pedido'] ?></p>
<p>Status: <?= ucfirst($pedido['status']) ?></p>
<p>Total: R$ <?= number_format($pedido['total'], 2, ',', '.') ?></p>

<h3>Itens:</h3>
<table border="1" cellpadding="5" cellspacing="0">
    <thead>
        <tr>
            <th>Produto</th>
            <th>Quantidade</th>
            <th>Preço unit.</th>
            <th>Subtotal</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($itens as $item): ?>
        <tr>
            <td><?= htmlspecialchars($item['nome']) ?></td>
            <td><?= $item['quantidade'] ?></td>
            <td>R$ <?= number_format($item['preco_unitario'], 2, ',', '.') ?></td>
            <td>R$ <?= number_format($item['preco_unitario'] * $item['quantidade'], 2, ',', '.') ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php include '../templates/footer.php'; ?>