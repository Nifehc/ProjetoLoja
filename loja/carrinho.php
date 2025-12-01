<?php
require_once "../config.php";
include '../templates/header.php';


if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_role'] !== 'cliente') {
    $_SESSION['url_retorno'] = $_SERVER['REQUEST_URI'];
    header("Location: ../index.php?erro=login_necessario");
    exit;
}

$carrinho = $_SESSION['carrinho'] ?? [];

$produtos_no_carrinho = [];
$total_geral = 0;

if ($carrinho) {
    $ids = implode(',', array_keys($carrinho));
    $stmt = $pdo->query("SELECT * FROM produtos WHERE id IN ($ids)");
    $produtos_no_carrinho = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($produtos_no_carrinho as &$produto) {
        $produto['quantidade'] = $carrinho[$produto['id']];
        $produto['subtotal'] = $produto['quantidade'] * $produto['preco'];
        $total_geral += $produto['subtotal'];
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['qtd_produtos']) && is_array($_POST['qtd_produtos'])) {
        foreach ($_POST['qtd_produtos'] as $id => $qtd) {
            $qtd = intval($qtd);
            if ($qtd <= 0) {
                unset($_SESSION['carrinho'][$id]);
            } else {
                $stmt = $pdo->prepare("SELECT quantidade_em_estoque FROM produtos WHERE id = ?");
                $stmt->execute([$id]);
                $p = $stmt->fetch(PDO::FETCH_ASSOC);
                if ($p && $qtd <= $p['quantidade_em_estoque']) {
                    $_SESSION['carrinho'][$id] = $qtd;
                }
            }
        }
    }
    header("Location: carrinho.php");
    exit;
}
?>

<h1>Seu Carrinho</h1>
<a href="index.php">Continuar comprando</a>

<?php if (!$produtos_no_carrinho): ?>
    <p>Seu carrinho está vazio!</p>
<?php else: ?>
<form method="POST" action="">
    <table border="1" cellpadding="5" cellspacing="0" style="width:100%; max-width:800px;">
        <thead>
            <tr>
                <th>Foto</th>
                <th>Produto</th>
                <th>Preço unit.</th>
                <th>Quantidade</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($produtos_no_carrinho as $p): ?>
                <tr>
                    <td style="text-align:center;">
                        <?php if ($p['foto'] && file_exists('../' . $p['foto'])): ?>
                            <img src="../<?= htmlspecialchars($p['foto']) ?>" alt="Foto do produto" width="60" style="object-fit:cover; border:1px solid #ccc; padding:2px;">
                        <?php else: ?>
                            -
                        <?php endif; ?>
                    </td>
                    <td><?= htmlspecialchars($p['nome']) ?></td>
                    <td>R$ <?= number_format($p['preco'], 2, ',', '.') ?></td>
                    <td style="text-align:center;">
                        <input type="number" name="qtd_produtos[<?= $p['id'] ?>]" value="<?= $p['quantidade'] ?>" min="0" max="<?= $p['quantidade_em_estoque'] ?>" style="width:60px;">
                    </td>
                    <td>R$ <?= number_format($p['subtotal'], 2, ',', '.') ?></td>
                </tr>
            <?php endforeach; ?>
            <tr>
                <td colspan="4" style="text-align:right; font-weight:bold;">Total:</td>
                <td style="font-weight:bold;">R$ <?= number_format($total_geral, 2, ',', '.') ?></td>
            </tr>
        </tbody>
    </table>
    <br>
    <button type="submit" style="padding:8px 16px;">Atualizar Quantidades</button>
</form>

<br>
<a href="finalizar.php" style="font-weight:bold;">Finalizar Compra</a>

<?php endif; ?>

<?php include '../templates/footer.php'; ?>