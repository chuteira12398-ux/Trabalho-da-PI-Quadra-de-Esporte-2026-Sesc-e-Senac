<?php

require_once "conexao.php";

$ocupacoes = buscar_todos($conexao, "SELECT * FROM ocupacoes ORDER BY id");

$totalPessoas = 0;
$totalCapacidade = 0;

foreach ($ocupacoes as $ambiente) {
    $totalPessoas += (int)$ambiente["pessoas"];
    $totalCapacidade += (int)$ambiente["capacidade"];
}

$ocupacaoGeral = $totalCapacidade > 0
    ? round(($totalPessoas / $totalCapacidade) * 100)
    : 0;
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ocupações - SportPlex</title>
    <link rel="icon" href="img/logo.png">
    <link rel="stylesheet" href="marca.css">
    <link rel="stylesheet" href="ocupacoes.css">
</head>
<body>

<header class="topo-ocupacoes">
    <a href="index.php" class="logo-marca">
        <img src="img/logo.png" alt="SportPlex">
    </a>
    <a class="voltar-ocupacao" href="index.php">Voltar ao início</a>
</header>

<main class="container-ocupacoes">
    <section class="introducao">
        <h2>Ocupação da Academia</h2>
        <p>Confira a quantidade de pessoas e a ocupação dos ambientes da SportPlex.</p>
    </section>

    <section class="resumo">
        <div class="card-resumo">
            <h3>Ocupação geral</h3>
            <strong><?= $ocupacaoGeral ?>%</strong>
        </div>
        <div class="card-resumo">
            <h3>Pessoas presentes</h3>
            <strong><?= $totalPessoas ?></strong>
        </div>
        <div class="card-resumo">
            <h3>Capacidade total</h3>
            <strong><?= $totalCapacidade ?></strong>
        </div>
    </section>

    <section class="ambientes">
        <h2>Ocupação por ambiente</h2>
        <div class="grade-ambientes">
            <?php foreach ($ocupacoes as $ambiente): ?>
                <?php
                    $percentual = (int)$ambiente["ocupacao"];

                    if ($percentual >= 80) {
                        $situacao = "Alta ocupação";
                        $classe = "alta";
                    } elseif ($percentual >= 50) {
                        $situacao = "Ocupação moderada";
                        $classe = "media";
                    } else {
                        $situacao = "Pouco movimentado";
                        $classe = "baixa";
                    }
                ?>

                <div class="card-ambiente">
                    <h3><?= h($ambiente["nome"]) ?></h3>

                    <div class="informacoes">
                        <span>Ocupação</span>
                        <strong><?= $percentual ?>%</strong>
                    </div>

                    <div class="barra">
                        <div class="progresso <?= $classe ?>" style="width: <?= $percentual ?>%"></div>
                    </div>

                    <p>Pessoas presentes: <strong><?= (int)$ambiente["pessoas"] ?></strong></p>
                    <p>Capacidade: <strong><?= (int)$ambiente["capacidade"] ?></strong></p>
                    <span class="situacao <?= $classe ?>"><?= h($situacao) ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
</main>

<footer class="rodape-ocupacoes">
    <p>2026 SportPlex. Todos os direitos reservados.</p>
</footer>

</body>
</html>
