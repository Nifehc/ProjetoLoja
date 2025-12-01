<?php
require_once "../config.php";
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_role'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'] ?? '';
    $descricao = $_POST['descricao'] ?? '';
    $quantidade = intval($_POST['quantidade'] ?? 0);
    $preco = floatval(str_replace(',', '.', $_POST['preco'] ?? '0'));
    $foto = null;

    if (!$nome) {
        $erro = "Nome é obrigatório!";
    }

    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        $arquivo_tmp = $_FILES['foto']['tmp_name'];
        $nome_arquivo = basename($_FILES['foto']['name']);
        $extensao = strtolower(pathinfo($nome_arquivo, PATHINFO_EXTENSION));
        $extensoes_validas = ['jpg', 'jpeg', 'png', 'gif'];

        if (!in_array($extensao, $extensoes_validas)) {
            $erro = "Formato de imagem não permitido. Use: jpg, jpeg, png ou gif.";
        } else {
            $pasta_upload = '../uploads/';
            if (!is_dir($pasta_upload)) {
                mkdir($pasta_upload, 0755, true);
            }

            $novo_nome = uniqid() . '.' . $extensao;
            $destino = $pasta_upload . $novo_nome;

            if (move_uploaded_file($arquivo_tmp, $destino)) {
                $foto = 'uploads/' . $novo_nome;
            } else {
                $erro = "Erro ao mover arquivo enviado.";
            }
        }
    }

    if (!$erro) {
        $stmt = $pdo->prepare("INSERT INTO produtos (nome, descricao, quantidade_em_estoque, preco, foto) VALUES (?, ?, ?, ?, ?)");
        if ($stmt->execute([$nome, $descricao, $quantidade, $preco, $foto])) {
            header("Location: list.php");
            exit;
        } else {
            $erro = "Erro ao adicionar produto";
        }
    }
}
?>

<?php include '../templates/header.php'; ?>

<h2>Adicionar Produto</h2>

<?php if ($erro): ?>
<p style="color:red;"><?= htmlspecialchars($erro) ?></p>
<?php endif; ?>

<form method="POST" action="" enctype="multipart/form-data">
    <label>Nome:</label><br>
    <input type="text" name="nome" required><br><br>

    <label>Descrição:</label><br>
    <textarea name="descricao"></textarea><br><br>

    <label>Quantidade inicial:</label><br>
    <input type="number" name="quantidade" min="0" value="0" required><br><br>

    <label>Preço:</label><br>
    <input type="text" name="preco" value="0,00" required><br><br>

    <label>Foto do produto:</label><br>
    <input type="file" name="foto" accept="image/*"><br><br>

    <button type="submit">Adicionar</button>
</form>

<p><a href="list.php">Voltar à lista de produtos</a></p>

<?php include '../templates/footer.php'; ?>