<?php
require_once "../config.php";
include '../templates/header.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_role'] !== 'cliente') {
    header("Location: ../index.php");
    exit;
}

$carrinho = $_SESSION['carrinho'] ?? [];

if (!$carrinho) {
    header("Location: index.php");
    exit;
}

$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $pdo->beginTransaction();

        $ids = implode(',', array_keys($carrinho));
        $stmt = $pdo->query("SELECT * FROM produtos WHERE id IN ($ids) FOR UPDATE");
        $produtos = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $produtos[$row['id']] = $row;
        }

        $total = 0;
        foreach ($carrinho as $produto_id => $qtd) {
            if (!isset($produtos[$produto_id])) {
                throw new Exception("Produto não encontrado: $produto_id");
            }
            if ($produtos[$produto_id]['quantidade_em_estoque'] < $qtd) {
                throw new Exception("Estoque insuficiente para produto: " . $produtos[$produto_id]['nome']);
            }
            $total += $produtos[$produto_id]['preco'] * $qtd;
        }

        
        $stmt = $pdo->prepare("INSERT INTO pedidos (usuario_id, total, status) VALUES (?, ?, 'finalizado')");
        $stmt->execute([$_SESSION['usuario_id'], $total]);
        $pedido_id = $pdo->lastInsertId();

        
        foreach ($carrinho as $produto_id => $qtd) {
            $preco_un = $produtos[$produto_id]['preco'];

            
            $stmt = $pdo->prepare("INSERT INTO itens_pedido (pedido_id, produto_id, quantidade, preco_unitario) VALUES (?, ?, ?, ?)");
            $stmt->execute([$pedido_id, $produto_id, $qtd, $preco_un]);

            
            $nova_quant = $produtos[$produto_id]['quantidade_em_estoque'] - $qtd;
            $stmt = $pdo->prepare("UPDATE produtos SET quantidade_em_estoque = ? WHERE id = ?");
            $stmt->execute([$nova_quant, $produto_id]);

            
            $stmt = $pdo->prepare("INSERT INTO movimentacoes (produto_id, tipo, quantidade, usuario_id) VALUES (?, 'saida', ?, ?)");
            $stmt->execute([$produto_id, $qtd, $_SESSION['usuario_id']]);
        }

        $pdo->commit();

        $_SESSION['carrinho'] = [];
        $msg = "Compra finalizada com sucesso! Pedido nº " . $pedido_id;
    } catch (Exception $e) {
        $pdo->rollBack();
        $msg = "Erro ao finalizar compra: " . $e->getMessage();
    }
}
?>

<h1>Finalizar Compra</h1>

<?php if ($msg): ?>
    <p><?= htmlspecialchars($msg) ?></p>
    <p><a href="index.php">Voltar para loja</a></p>
<?php else: ?>
    <p>Confirme a finalização da compra.</p>
    <form method="POST">
        <button type="submit">Finalizar Compra</button>
    </form>
    <p><a href="carrinho.php">Voltar ao carrinho</a></p>
<?php endif; ?>

<?php include '../templates/footer.php'; ?>