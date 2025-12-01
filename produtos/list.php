<?php
require_once "../config.php";

if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_role'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}

$stmt = $pdo->query("SELECT * FROM produtos ORDER BY nome");
$produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);

include '../templates/header.php';
?>

<h2>Lista de Produtos</h2>

<p><a href="create.php">Adicionar novo produto</a></p>

<?php if (count($produtos) === 0): ?>
    <p><strong>A loja ainda não possui produtos adicionados.</strong></p>
<?php else: ?>
    <table border="1" cellpadding="5" cellspacing="0" style="margin-top:10px; width: 100%;">
        <thead>
            <tr>
                <th>ID</th>
                <th>Foto</th>
                <th>Nome</th>
                <th>Descrição</th>
                <th>Quantidade em estoque</th>
                <th>Preço</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach($produtos as $p): ?>
            <tr>
                <td><?= $p['id'] ?></td>
                <td style="text-align:center;">
                    <?php if ($p['foto']): ?>
                        <img src="../<?= htmlspecialchars($p['foto']) ?>" alt="Foto" width="60" style="object-fit:cover;">
                    <?php else: ?>
                        -
                    <?php endif; ?>
                </td>
                <td><?= htmlspecialchars($p['nome']) ?></td>
                <td><?= htmlspecialchars($p['descricao']) ?></td>
                <td style="text-align:center;"><?= $p['quantidade_em_estoque'] ?></td>
                <td style="text-align:right;">R$ <?= number_format($p['preco'], 2, ',', '.') ?></td>
                <td style="white-space: nowrap;">
                    <a href="edit.php?id=<?= $p['id'] ?>">Editar</a> |
                    <a href="delete.php?id=<?= $p['id'] ?>" onclick="return confirm('Confirma exclusão?')">Excluir</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<p><a href="../admin/dashboard.php">Voltar ao painel administrativo</a></p>

<?php include '../templates/footer.php'; ?>