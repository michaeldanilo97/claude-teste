<?php
declare(strict_types=1);

$title = 'Claude Teste';
$now = new DateTimeImmutable('now');
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title) ?></title>
    <style>
        body {
            font-family: system-ui, -apple-system, sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
            background: #f5f5f5;
        }
        main {
            background: #fff;
            padding: 2rem 3rem;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            text-align: center;
        }
        h1 { margin-top: 0; }
        p { color: #555; }
    </style>
</head>
<body>
    <main>
        <h1>Olá, mundo!</h1>
        <p>Bem-vindo ao <?= htmlspecialchars($title) ?>.</p>
        <p>Data e hora do servidor: <?= $now->format('d/m/Y H:i:s') ?></p>
        <p>Versão do PHP: <?= htmlspecialchars(PHP_VERSION) ?></p>
    </main>
</body>
</html>
