<?php
require_once "config.php";

$erro = '';
$sucesso = '';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $email = $_POST['email'] ?? '';

    $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if($user){
        $token = bin2hex(random_bytes(16));
        $expiration = date('Y-m-d H:i:s', strtotime('+1 hour'));

        $stmt = $pdo->prepare("UPDATE usuarios SET reset_token = ?, token_expiration = ? WHERE id = ?");
        $stmt->execute([$token, $expiration, $user['id']]);

        $link = "http://localhost/SiteAtividadeFinal/reset_pass.php?token=$token";

        $sucesso = "Link de redefinição de senha (válido por 1 hora): <a href='$link'>$link</a>";

        
    } else {
        $erro = "Email não encontrado";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Redefinir senha - Sistema</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <h2>Redefinir senha</h2>

    <?php if($erro): ?>
        <p style="color:red;"><?= htmlspecialchars($erro) ?></p>
    <?php endif; ?>
    <?php if($sucesso): ?>
        <p style="color:green"><?= $sucesso ?></p>
    <?php else: ?>
    <form method="POST" action="">
        <label>Email:</label><br>
        <input type="email" name="email" required><br><br>
        <button type="submit">Enviar link de redefinição</button>
    </form>
    <?php endif; ?>

    <p><a href="index.php">Voltar ao login</a></p>
</body>
</html>