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

$stmt = $pdo->prepare("SELECT * FROM produtos WHERE id = ?");
$stmt->execute([$id]);
$produto = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$produto) {
    header("Location: list.php");
    exit;
}

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'] ?? '';
    $descricao = $_POST['descricao'] ?? '';
    $quantidade = intval($_POST['quantidade'] ?? 0);
    $preco = floatval(str_replace(',', '.', $_POST['preco'] ?? '0'));
    $fotoAntiga = $produto['foto'];
    $fotoNova = $fotoAntiga;

    if (!$nome) {
        $erro = "Nome é obrigatório!";
    }

    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        $arquivo_tmp = $_FILES['foto']['tmp_name'];
        $nome_arquivo = basename($_FILES['foto']['name']);
        $extensao = strtolower(pathinfo($nome_arquivo, PATHINFO_EXTENSION));
        $extensoes_validas = ['jpg', 'jpeg', 'png', 'gif'];

        if (!in_array($extensao, $extensoes_validas)) {
            $erro = "Formato de imagem não permitido. Use jpg, jpeg, png ou gif.";
        } else {
            $pasta_upload = '../uploads/';
            if (!is_dir($pasta_upload)) {
                mkdir($pasta_upload, 0755, true);
            }
            $novo_nome = uniqid() . '.' . $extensao;
            $destino = $pasta_upload . $novo_nome;

            if (move_uploaded_file($arquivo_tmp, $destino)) {
                $fotoNova = 'uploads/' . $novo_nome;

                if ($fotoAntiga && file_exists('../' . $fotoAntiga) && $fotoAntiga !== $fotoNova) {
                    unlink('../' . $fotoAntiga);
                }
            } else {
                $erro = "Erro ao mover arquivo enviado.";
            }
        }
    }

    if (!$erro) {
        $stmt = $pdo->prepare("UPDATE produtos SET nome = ?, descricao = ?, quantidade_em_estoque = ?, preco = ?, foto = ? WHERE id = ?");
        if ($stmt->execute([$nome, $descricao, $quantidade, $preco, $fotoNova, $id])) {
            header("Location: list.php");
            exit;
        } else {
            $erro = "Erro ao atualizar produto.";
        }
    }
}
?>

<?php include '../templates/header.php'; ?>

<h2>Editar Produto</h2>

<?php if ($erro): ?>
<p style="color:red;"><?= htmlspecialchars($erro) ?></p>
<?php endif; ?>

<form method="POST" action="" enctype="multipart/form-data">
    <label>Nome:</label><br>
    <input type="text" name="nome" value="<?= htmlspecialchars($produto['nome']) ?>" required><br><br>

    <label>Descrição:</label><br>
    <textarea name="descricao"><?= htmlspecialchars($produto['descricao']) ?></textarea><br><br>

    <label>Quantidade:</label><br>
    <input type="number" name="quantidade" min="0" value="<?= $produto['quantidade_em_estoque'] ?>" required><br><br>

    <label>Preço:</label><br>
    <input type="text" name="preco" value="<?= number_format($produto['preco'], 2, ',', '.') ?>" required><br><br>

    <label>Foto atual:</label><br>
    <?php if ($produto['foto'] && file_exists('../' . $produto['foto'])): ?>
        <img src="../<?= htmlspecialchars($produto['foto']) ?>" alt="Foto" width="100" style="object-fit:cover;"><br><br>
    <?php else: ?>
        <p>Sem foto.</p>
    <?php endif; ?>

    <label>Alterar foto do produto (opcional):</label><br>
    <input type="file" name="foto" accept="image/*"><br><br>

    <button type="submit">Salvar alterações</button>
</form>

<p><a href="list.php">Voltar à lista de produtos</a></p>

<?php include '../templates/footer.php'; ?>