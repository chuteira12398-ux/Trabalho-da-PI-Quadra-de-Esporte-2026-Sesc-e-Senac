<?php

require_once "conexao.php";
require_once "includes/icones.php";

$aulas = buscar_todos($conexao, "SELECT * FROM aulas ORDER BY id");
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aulas - SportPlex</title>
    <link rel="icon" href="img/logo.png">
    <link rel="stylesheet" href="marca.css">
    <link rel="stylesheet" href="aulas.css">
</head>
<body>

<header class="topo">
    <a href="index.php" class="logo-marca">
        <img src="img/logo.png" alt="SportPlex">
    </a>
    <nav>
        <a href="index.php">Início</a>
        <a href="index.php?pagina=loja">Loja</a>
        <a href="index.php?pagina=eventos">Eventos</a>
    </nav>
</header>

<main class="container">
    <h1>Nossas aulas</h1>
    <p class="subtitulo">Conheça nossos professores e escolha sua próxima atividade.</p>

    <section class="grade-aulas">
        <?php foreach ($aulas as $aula): ?>
            <article class="card-aula">
                <div class="ui-icone aula-destaque">
                    <?= foto_item($aula["icone"], $aula["nome"]) ?>
                </div>

                <div class="conteudo-aula">
                    <h2><?= h($aula["nome"]) ?></h2>
                    <h3>Prof. <?= h($aula["professor"]) ?></h3>
                    <p><?= h($aula["descricao"]) ?></p>
                    <p class="horarios"><?= h($aula["dias"]) ?></p>
                    <p class="preco">R$ <?= moeda($aula["preco"]) ?> por aula</p>
                    <a href="inscricao_aulas.php?id=<?= (int)$aula["id"] ?>" class="botao">Participar</a>
                </div>
            </article>
        <?php endforeach; ?>
    </section>
</main>

<footer>
    2026 SportPlex | Trabalho escolar
</footer>

</body>
</html>
