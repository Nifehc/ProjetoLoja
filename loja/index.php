<?php
require_once "../config.php";
include '../templates/header.php';


$stmt = $pdo->query("SELECT * FROM produtos WHERE quantidade_em_estoque > 0 ORDER BY nome");
$produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (!isset($_SESSION['carrinho'])) {
    $_SESSION['carrinho'] = [];
}

$msg = '';



if (isset($_GET['adicionar'])) {
    
    
    if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_role'] !== 'cliente') {
        $_SESSION['url_retorno'] = $_SERVER['REQUEST_URI'];
        header("Location: ../index.php?erro=login_necessario");
        exit;
    }

    $produto_id = intval($_GET['adicionar']);
    $quantidade_solicitada = max(1, intval($_GET['quantidade'] ?? 1)); // pega quantidade ou 1 padrão

    
    $stmt = $pdo->prepare("SELECT * FROM produtos WHERE id = ? AND quantidade_em_estoque > 0");
    $stmt->execute([$produto_id]);
    $produto = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($produto) {
        $estoque_disponivel = $produto['quantidade_em_estoque'];
        $quantidade_no_carrinho = $_SESSION['carrinho'][$produto_id] ?? 0;

        $quantidade_total = $quantidade_no_carrinho + $quantidade_solicitada;

        if ($quantidade_total > $estoque_disponivel) {
            $msg = "Você não pode adicionar mais que o estoque disponível ({$estoque_disponivel}) deste produto.";
        } else {
            $_SESSION['carrinho'][$produto_id] = $quantidade_total;
            header("Location: index.php");
            exit;
        }
    } else {
        $msg = "Produto não disponível ou sem estoque.";
    }
}
?>

<style>
  .products-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit,minmax(250px,1fr));
    gap: 20px;
  }
  .product-card {
    background: white;
    padding: 15px;
    border-radius: 8px;
    box-shadow: 0 1px 6px rgba(0,0,0,0.1);
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
  }
  .product-card img {
    max-width: 100%;
    max-height: 180px;
    border-radius: 6px;
    object-fit: contain;
    margin-bottom: 15px;
  }
  .product-name {
    font-weight: 700;
    font-size: 1.1rem;
    margin-bottom: 5px;
    color: #333;
  }
  .product-price {
    font-size: 1.25rem;
    font-weight: 700;
    color: #007bff;
    margin-bottom: 15px;
  }
  .quantity-input {
    margin-bottom: 10px;
    width: 60px;
    font-size: 1rem;
    padding: 5px;
    border-radius: 4px;
    border: 1px solid #ccc;
    text-align: center;
  }
  button.add-btn {
    background-color: #28a745;
    color: white;
    border: 0;
    border-radius: 4px;
    font-weight: 700;
    padding: 10px 15px;
    cursor: pointer;
    transition: background-color 0.2s ease;
  }
  button.add-btn:hover {
    background-color: #218838;
  }
</style>

<h1>Loja Online</h1>
<p><a href="carrinho.php">Ver Carrinho (<?= array_sum($_SESSION['carrinho'] ?? []) ?>)</a></p>

<?php if ($msg): ?>
    <p style="color:red;"><?= htmlspecialchars($msg) ?></p>
<?php endif; ?>

<div class="products-grid">
<?php if (count($produtos) === 0): ?>
  <p><strong>Desculpe, no momento não temos produtos disponíveis.</strong></p>
<?php else: ?>
  <?php foreach ($produtos as $p): ?>
    <div class="product-card">
      <?php if ($p['foto']): ?>
        <img src="../<?= htmlspecialchars($p['foto']) ?>" alt="<?= htmlspecialchars($p['nome']) ?>">
      <?php else: ?>
        <img src="https://via.placeholder.com/250x180?text=Sem+Imagem" alt="Sem imagem">
      <?php endif; ?>
      <div class="product-name"><?= htmlspecialchars($p['nome']) ?></div>
      <div class="product-price">R$ <?= number_format($p['preco'], 2, ',', '.') ?></div>
      <form method="GET" action="">
        <input type="hidden" name="adicionar" value="<?= $p['id'] ?>">
        <input type="number" name="quantidade" class="quantity-input" value="1" min="1" max="<?= $p['quantidade_em_estoque'] ?>" title="Quantidade">
        <br>
        <button type="submit" class="add-btn">Adicionar ao carrinho</button>
      </form>
    </div>
  <?php endforeach; ?>
<?php endif; ?>
</div>

<?php include '../templates/footer.php'; ?>