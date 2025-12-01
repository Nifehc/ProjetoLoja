    <footer>
        <div class="footer-container">
            <p>&copy; <?= date('Y') ?> Loja Online. Todos os direitos reservados.</p>
            <nav>
                <a href="/loja/index.php">Loja</a>
                <a href="/contato.php">Contato</a>
                <a href="/sobre.php">Sobre</a>
                <a href="/politica_privacidade.php">Política de Privacidade</a>
            </nav>
        </div>
    </footer>
    <style>
        footer {
            background-color: #222;
            color: #ccc;
            padding: 25px 20px;
            text-align: center;
            font-size: 0.875rem;
            margin-top: 50px;
        }
        footer .footer-container {
            max-width: 1200px;
            margin: 0 auto;
        }
        footer nav {
            margin-top: 12px;
            display: flex;
            justify-content: center;
            gap: 25px;
            flex-wrap: wrap;
        }
        footer nav a {
            color: #ccc;
            text-decoration: none;
            transition: color 0.3s ease;
        }
        footer nav a:hover,
        footer nav a:focus {
            color: #007bff;
            outline: none;
        }
        @media(max-width: 600px) {
            footer nav {
                flex-direction: column;
                gap: 12px;
            }
        }
    </style>
</body>
</html>