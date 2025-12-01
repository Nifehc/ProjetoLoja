<?php
require_once "../config.php";

if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_role'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}

$id = intval($_GET['id'] ?? 0);
if (!$id) {
    header("Location: list.php");
    exit;
}


$stmt = $pdo->prepare("SELECT foto FROM produtos WHERE id = ?");
$stmt->execute([$id]);
$produto = $stmt->fetch(PDO::FETCH_ASSOC);

if ($produto) {
    if ($produto['foto'] && file_exists('../' . $produto['foto'])) {
        unlink('../' . $produto['foto']);
    }

    $pdo->beginTransaction();
    try {
        
        $stmtItens = $pdo->prepare("DELETE FROM itens_pedido WHERE produto_id = ?");
        $stmtItens->execute([$id]);

        
        $stmtMovs = $pdo->prepare("DELETE FROM movimentacoes WHERE produto_id = ?");
        $stmtMovs->execute([$id]);

        
        $stmtDel = $pdo->prepare("DELETE FROM produtos WHERE id = ?");
        $stmtDel->execute([$id]);

        $pdo->commit();
    } catch (Exception $e) {
        $pdo->rollBack();
        die("Erro ao apagar produto: " . $e->getMessage());
    }
}

header("Location: list.php");
exit;