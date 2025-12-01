<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$usuario_nome = $_SESSION['usuario_nome'] ?? null;
$usuario_role = $_SESSION['usuario_role'] ?? null;
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Sua Loja Online</title>
    <link rel="stylesheet" href="/css/styles.css" />
    <style>
        
        * {
            box-sizing: border-box;
        }
        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f7f8fa;
            color: #333;
            padding-top: 60px; 
        }
        header {
            position: fixed;
            top: 0;
            width: 100%;
            background: #007bff;
            color: white;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 25px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.15);
            z-index: 1000;
        }
        .header-left {
            font-weight: 700;
            font-size: 1.5rem;
            cursor: pointer;
        }
        nav {
            display: flex;
            gap: 18px;
        }
        nav a {
            color: white;
            font-weight: 600;
            text-decoration: none;
            padding: 8px 12px;
            border-radius: 4px;
            transition: background-color 0.3s ease;
        }
        nav a:hover,
        nav a:focus {
            background-color: rgba(255,255,255,0.3);
            outline: none;
        }
        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
            font-weight: 600;
            font-size: 0.95rem;
        }
        .user-info a {
            color: #FF0000;
            text-decoration: none;
            font-weight: 700;
            padding: 6px 10px;
            border-radius: 4px;
            background-color: rgba(255, 255, 255, 0.2);
            transition: background-color 0.3s ease;
        }
        .user-info a:hover {
            background-color: rgba(255, 255, 255, 0.4);
        }
        @media (max-width: 600px) {
            nav {
                display: none;
            }
            body {
                padding-top: 50px;
            }
            header {
                height: 50px;
                padding: 0 15px;
            }
            .header-left {
                font-size: 1.25rem;
            }
        }
    </style>
</head>
<body>
<header>
    <div class="header-left" onclick="window.location.href='/loja/index.php'">
        Minha Loja
    </div>
    <nav>
        <a href="/loja/index.php">Loja</a>
        <?php if ($usuario_nome): ?>
            <?php if ($usuario_role === 'cliente'): ?>
                <a href="/loja/carrinho.php">Carrinho</a>
                <a href="/loja/meus_pedidos.php">Meus Pedidos</a>
            <?php elseif ($usuario_role === 'admin'): ?>
                <a href="/admin/dashboard.php">Admin</a>
                <a href="/produtos/list.php">Produtos</a>
                <a href="/movimentacoes/list.php">Movimentações</a>
            <?php endif; ?>
        <?php else: ?>
            <a href="/index.php">Login</a>
            <a href="/register.php">Registrar</a>
        <?php endif; ?>
    </nav>
    <?php if ($usuario_nome): ?>
    <div class="user-info">
        <span>Olá, <?= htmlspecialchars($usuario_nome) ?></span>
        <a href="/logout.php" title="Sair">Sair</a>
    </div>
    <?php endif; ?>
</header>