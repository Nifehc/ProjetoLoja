<?php
require_once "config.php";

if (isset($_SESSION['usuario_id'])) {
    if (isset($_SESSION['usuario_role']) && $_SESSION['usuario_role'] === 'admin') {
        header("Location: admin/dashboard.php");
    } else {
        header("Location: loja/index.php");
    }
    exit;
}

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $senha = $_POST['senha'] ?? '';

    if (!$email) {
        $erro = "Digite um email válido!";
    } elseif (!$senha) {
        $erro = "Digite a senha!";
    } else {
        $stmt = $pdo->prepare("SELECT id, nome, senha, role FROM usuarios WHERE email = ?");
        $stmt->execute([$email]);
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($usuario && password_verify($senha, $usuario['senha'])) {
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['usuario_nome'] = $usuario['nome'];
            $_SESSION['usuario_role'] = $usuario['role'];

            if ($usuario['role'] === 'admin') {
                header("Location: admin/dashboard.php");
            } else {
                header("Location: loja/index.php");
            }
            exit;
        } else {
            $erro = "Email ou senha inválidos.";
        }
    }
}
?>

<?php include 'templates/header.php'; ?>

<style>
  body, html {
    height: 100%;
    margin: 0;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: #f7f8fa;
  }
  .login-container {
    height: 100%;
    display: flex;
    justify-content: center;
    align-items: center;
  }
  .login-box {
    background: white;
    padding: 40px;
    box-shadow: 0 0 15px rgba(0,0,0,0.1);
    border-radius: 8px;
    width: 350px;
  }
  h2 {
    text-align: center;
    margin-bottom: 30px;
    color: #333;
  }
  label {
    font-weight: bold;
  }
  input[type="email"], input[type="password"] {
    width: 100%;
    padding: 12px 15px;
    margin: 8px 0 20px 0;
    border: 1px solid #ccc;
    border-radius: 4px;
    box-sizing: border-box;
  }
  button {
    background-color: #007bff;
    color: white;
    padding: 12px;
    width: 100%;
    border: none;
    border-radius: 4px;
    font-weight: bold;
    cursor: pointer;
    transition: background-color 0.25s ease;
  }
  button:hover {
    background-color: #0056b3;
  }
  .links {
    text-align: center;
    margin-top: 15px;
  }
  .links a {
    text-decoration: none;
    color: #007bff;
    margin: 0 8px;
    font-size: 0.875rem;
  }
  .error-msg {
    color: #cc0000;
    margin-bottom: 10px;
    font-weight: bold;
    text-align: center;
  }
</style>

<div class="login-container">
  <div class="login-box">
    <h2>Entrar no Sistema</h2>

    <?php if ($erro): ?>
        <p class="error-msg"><?= htmlspecialchars($erro) ?></p>
    <?php endif; ?>

    <form method="POST" action="">
        <label>Email</label>
        <input type="email" name="email" required autofocus placeholder="seuemail@exemplo.com">

        <label>Senha</label>
        <input type="password" name="senha" required placeholder="••••••••">

        <button type="submit">Entrar</button>
    </form>

    <div class="links">
      <a href="register.php">Registrar</a> |
      <a href="reset_request.php">Esqueceu a senha?</a>
    </div>
  </div>
</div>

<?php include 'templates/footer.php'; ?>