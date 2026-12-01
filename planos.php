<?php

require_once "conexao.php";

$planos = buscar_todos($conexao, "SELECT * FROM planos ORDER BY preco");
$voltarLink = "index.php";
$voltarTexto = "Voltar ao início";
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Planos - SportPlex</title>
    <link rel="icon" href="img/logo.png">
    <link rel="stylesheet" href="marca.css">
    <link rel="stylesheet" href="planos.css">
</head>
<body>

<header class="cabecalho-planos">
    <a href="index.php" class="logo-marca">
        <img src="img/logo.png" alt="SportPlex">
    </a>
    <a href="index.php">Voltar ao início</a>
</header>

<main class="container-planos">
    <h1 class="titulo-planos">Nossos Planos</h1>
    <p class="descricao-planos">Escolha o plano ideal para você.</p>

    <div class="grade-planos">
        <?php foreach ($planos as $plano): ?>
            <div class="card-plano">
                <h2><?= h($plano["nome"]) ?></h2>
                <p class="preco-plano">R$ <?= moeda($plano["preco"]) ?></p>
                <p><?= h($plano["descricao"]) ?></p>
                <ul>
                    <?php foreach (explode("|", $plano["beneficios"]) as $beneficio): ?>
                        <li><?= h($beneficio) ?></li>
                    <?php endforeach; ?>
                </ul>
                <a href="pagamento.php?plano=<?= urlencode($plano["codigo"]) ?>" class="btn-plano">
                    Escolher plano
                </a>
            </div>
        <?php endforeach; ?>
    </div>
</main>

<footer class="rodape-planos">
    <p>
        2026 SportPlex | Site feito pelo: Igor, Ronny, Matheus Miranda,
        Gabriel Brey, Bernardo, Vitoria, Luis Henrique e Murilo Schimidt.
    </p>
</footer>

</body>
</html>
