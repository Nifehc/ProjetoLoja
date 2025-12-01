<?php
require_once "../config.php";
include '../templates/header.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_role'] !== 'cliente') {
    header("Location: ../index.php");
    exit;
}

$usuario_id = $_SESSION['usuario_id'];
$stmt = $pdo->prepare("SELECT * FROM pedidos WHERE usuario_id = ? ORDER BY data_pedido DESC");
$stmt->execute([$usuario_id]);
$pedidos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h1>Meus Pedidos</h1>
<p><a href="index.php">Voltar para a loja</a></p>

<?php if (!$pedidos): ?>
    <p>Você não realizou nenhum pedido ainda.</p>
<?php else: ?>
<table border="1" cellpadding="5" cellspacing="0">
    <thead>
        <tr>
            <th>Pedido</th>
            <th>Data</th>
            <th>Status</th>
            <th>Total</th>
            <th>Detalhes</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($pedidos as $p): ?>
        <tr>
            <td><?= $p['id'] ?></td>
            <td><?= $p['data_pedido'] ?></td>
            <td><?= ucfirst($p['status']) ?></td>
            <td>R$ <?= number_format($p['total'], 2, ',', '.') ?></td>
            <td><a href="pedido_detalhe.php?id=<?= $p['id'] ?>">Ver</a></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php endif; ?>

<?php include '../templates/footer.php'; ?>