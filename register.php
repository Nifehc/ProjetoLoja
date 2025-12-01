<?php
require_once "config.php";

$erro = '';
$sucesso = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $senha = $_POST['senha'] ?? '';
    $senhaConfirm = $_POST['senhaConfirm'] ?? '';

    if (!$nome) {
        $erro = "Digite seu nome";
    } elseif (!$email) {
        $erro = "Digite um email válido";
    } elseif (!$senha) {
        $erro = "Digite a senha";
    } elseif ($senha !== $senhaConfirm) {
        $erro = "As senhas não coincidem";
    } else {
        
        $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE email = ?");
        $stmt->execute([$email]);

        if ($stmt->rowCount() > 0) {
            $erro = "Email já cadastrado!";
        } else {
            
            $senhaHash = password_hash($senha, PASSWORD_DEFAULT);
            $insert = $pdo->prepare("INSERT INTO usuarios (nome, email, senha, role) VALUES (?, ?, ?, 'cliente')");
            if ($insert->execute([$nome, $email, $senhaHash])) {
                $sucesso = "Cadastro realizado com sucesso! <a href='index.php'>Clique aqui para entrar</a>.";
            } else {
                $erro = "Erro ao cadastrar, tente novamente.";
            }
        }
    }
}
?>

<?php include 'templates/header.php'; ?>


<div class="login-container">
  <div class="login-box">
    <h2>Registrar Usuário</h2>

    <?php if ($erro): ?>
        <p class="error-msg"><?= htmlspecialchars($erro) ?></p>
    <?php elseif ($sucesso): ?>
        <p class="success-msg"><?= $sucesso ?></p>
    <?php endif; ?>

    <form method="POST" action="">
        <label>Nome</label>
        <input type="text" name="nome" required placeholder="Seu nome completo">

        <label>Email</label>
        <input type="email" name="email" required placeholder="seuemail@exemplo.com">

        <label>Senha</label>
        <input type="password" name="senha" required placeholder="••••••••">

        <label>Confirme a senha</label>
        <input type="password" name="senhaConfirm" required placeholder="••••••••">

        <button type="submit">Registrar</button>
    </form>
    
    <div class="links" style="text-align:center; margin-top:10px;">
      <a href="index.php">Já tem conta? Entrar</a>
    </div>
  </div>
</div>

<?php include 'templates/footer.php'; ?>