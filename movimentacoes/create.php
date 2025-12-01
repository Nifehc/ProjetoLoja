<?php
require_once "../config.php";

if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_role'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}

$erro = '';
$sucesso = '';

$stmtProd = $pdo->query("SELECT id, nome FROM produtos ORDER BY nome");
$produtos = $stmtProd->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $produto_id = intval($_POST['produto_id'] ?? 0);
    $tipo = $_POST['tipo'] ?? '';
    $quantidade = intval($_POST['quantidade'] ?? 0);

    if (!in_array($tipo, ['entrada', 'saida'])) {
        $erro = "Tipo inválido.";
    } elseif ($produto_id <= 0 || $quantidade <= 0) {
        $erro = "Produto e quantidade obrigatórios e válidos.";
    } else {
        $stmtP = $pdo->prepare("SELECT quantidade_em_estoque FROM produtos WHERE id = ?");
        $stmtP->execute([$produto_id]);
        $produto = $stmtP->fetch(PDO::FETCH_ASSOC);

        if (!$produto) {
            $erro = "Produto não encontrado.";
        } elseif ($tipo === 'saida' && $produto['quantidade_em_estoque'] < $quantidade) {
            $erro = "Estoque insuficiente para saída.";
        } else {
            $medida = ($tipo === 'entrada') ? +1 : -1;
            $nova_quant = $produto['quantidade_em_estoque'] + ($medida * $quantidade);

            $pdo->beginTransaction();
            try {
                $stmtUp = $pdo->prepare("UPDATE produtos SET quantidade_em_estoque = ? WHERE id = ?");
                $stmtUp->execute([$nova_quant, $produto_id]);

                $stmtMov = $pdo->prepare("INSERT INTO movimentacoes (produto_id, tipo, quantidade, usuario_id) VALUES (?, ?, ?, ?)");
                $stmtMov->execute([$produto_id, $tipo, $quantidade, $_SESSION['usuario_id']]);

                $pdo->commit();
                $sucesso = "Movimentação registrada com sucesso.";
            } catch (Exception $e) {
                $pdo->rollBack();
                $erro = "Erro ao registrar movimentação.";
            }
        }
    }
}
include '../templates/header.php';
?>

<h2>Registrar Movimentação</h2>

<?php if ($erro): ?>
    <p style="color:red;"><?= htmlspecialchars($erro) ?></p>
<?php endif; ?>

<?php if ($sucesso): ?>
    <p style="color:green;"><?= htmlspecialchars($sucesso) ?></p>
<?php endif; ?>

<form method="POST" action="">
    <label>Produto:</label><br>
    <select name="produto_id" required>
        <option value="">-- Selecione --</option>
        <?php foreach($produtos as $p): ?>
            <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['nome']) ?></option>
        <?php endforeach; ?>
    </select><br><br>

    <label>Tipo:</label><br>
    <select name="tipo" required>
        <option value="entrada">Entrada</option>
        <option value="saida">Saída</option>
    </select><br><br>

    <label>Quantidade:</label><br>
    <input type="number" name="quantidade" min="1" required><br><br>

    <button type="submit">Registrar</button>
</form>

<p><a href="list.php">Voltar à lista de movimentações</a></p>

<?php include '../templates/footer.php'; ?>