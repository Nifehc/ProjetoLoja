<?php
require_once "config.php";

$erro = '';
$sucesso = '';

$token = $_GET['token'] ?? '';

if(!$token){
    die("Token inválido.");
}

$stmt = $pdo->prepare("SELECT id, token_expiration FROM usuarios WHERE reset_token = ?");
$stmt->execute([$token]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$user){
    die("Token inválido.");
}

if(strtotime($user['token_expiration']) < time()){
    die("Token expirado.");
}

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $senha = $_POST['senha'] ?? '';
    $senha_confirm = $_POST['senha_confirm'] ?? '';

    if($senha !== $senha_confirm){
        $erro = "As senhas não coincidem.";
    } else {
        $hash = password_hash($senha, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE usuarios SET senha = ?, reset_token = NULL, token_expiration = NULL WHERE id = ?");
        if($stmt->execute([$hash, $user['id']])){
            $sucesso = "Senha alterada com sucesso! <a href='index.php'>Clique aqui para fazer login</a>";
        } else {
            $erro = "Erro ao alterar senha.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
    <title>Alterar senha - Sistema</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
<h2>Alterar senha</h2>

<?php if($erro): ?>
<p style="color:red"><?= htmlspecialchars($erro) ?></p>
<?php endif; ?>

<?php if($sucesso): ?>
<p style="color:green"><?= $sucesso ?></p>
<?php else: ?>

<form method="POST" action="">
    <label>Nova senha:</label><br>
    <input type="password" name="senha" required><br><br>

    <label>Confirme a nova senha:</label><br>
    <input type="password" name="senha_confirm" required><br><br>

    <button type="submit">Alterar senha</button>
</form>

<?php endif; ?>

</body>
</html>