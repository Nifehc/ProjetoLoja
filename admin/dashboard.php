<?php
require_once "../config.php";

if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_role'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}

include '../templates/header.php';
?>

<h1>Painel Administrativo</h1>
<p>Bem-vindo, <?= htmlspecialchars($_SESSION['usuario_nome']) ?></p>

<ul>
    <li><a href="../produtos/list.php">Gerenciar Produtos</a></li>
    <li><a href="../movimentacoes/list.php">Ver Movimentações</a></li>
</ul>

<?php include '../templates/footer.php'; ?>