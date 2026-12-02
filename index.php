<?php

require_once "conexao.php";
require_once "includes/icones.php";

$paginas = ["academia", "aulas", "eventos", "loja", "gourmet"];
$pagina = $_GET["pagina"] ?? "academia";

if (!in_array($pagina, $paginas, true)) {
    $pagina = "academia";
}

$aulas = buscar_todos($conexao, "SELECT * FROM aulas ORDER BY id");
$eventos = buscar_todos($conexao, "SELECT * FROM eventos ORDER BY data_evento, horario");
$produtos = buscar_todos($conexao, "SELECT * FROM produtos ORDER BY id");

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SportPlex</title>
    <link rel="icon" href="img/logo.png">
    <link rel="stylesheet" href="marca.css">
    <link rel="stylesheet" href="paginainicial.css">
</head>
<body>

<?php require "includes/topo.php"; ?>

<main class="container">

<?php if ($pagina === "academia"): ?>

    <h1>Academia</h1>
    <p class="subtitulo">Conheça nossa estrutura e equipamentos.</p>

    <section class="banner academia">
        <div>
            <h2>Treine na SportPlex</h2>
            <p>Uma estrutura completa para você alcançar seus objetivos.</p>
        </div>
    </section>

    <div class="indicadores">
        <div class="indicador">
            <h2>35%</h2>
            <p>Ocupação</p>
            <a href="ocupacoes.php" class="btn-indicador">Ver ocupações</a>
        </div>

        <div class="indicador">
            <h2>Padrão</h2>
            <p>Plano</p>
            <a href="planos.php" class="btn-indicador">Ver planos</a>
        </div>
    </div>

    <h2 class="titulo-secao">Equipamentos em destaque na SportPlex</h2>

    <section class="grade">
        <article class="card">
            <div class="foto musculacao"></div>
            <h3>Musculação</h3>
        </article>
        <article class="card">
            <div class="foto cardio"></div>
            <h3>Cardio</h3>
        </article>
        <article class="card">
            <div class="foto funcional"></div>
            <h3>Funcional</h3>
        </article>
    </section>

<?php elseif ($pagina === "aulas"): ?>

    <h1>Aulas SportPlex</h1>
    <p class="subtitulo">Conheça nossos professores e escolha sua atividade.</p>

    <section class="lista">
        <?php if (!$aulas): ?>
            <p class="subtitulo">Nenhuma aula cadastrada no momento.</p>
        <?php endif; ?>

        <?php foreach ($aulas as $aula): ?>
            <article class="card-aula">
                <div class="icone-aula ui-icone">
                    <?= foto_item($aula["icone"], $aula["nome"]) ?>
                </div>

                <div class="info">
                    <h3><?= h($aula["nome"]) ?></h3>
                    <p>Professor: <?= h($aula["professor"]) ?></p>
                    <p><?= h($aula["dias"]) ?></p>
                    <p>Horários: <?= h(str_replace(",", " e ", $aula["horarios"])) ?></p>
                    <p>R$ <?= moeda($aula["preco"]) ?> por aula</p>
                    <small><?= (int)$aula["vagas"] ?> vagas por horário</small>
                </div>

                <a href="inscricao_aulas.php?id=<?= (int)$aula["id"] ?>" class="botao pequeno">
                    Participar
                </a>
            </article>
        <?php endforeach; ?>
    </section>

<?php elseif ($pagina === "eventos"): ?>

    <h1>Eventos e Campeonatos</h1>
    <p class="subtitulo">Confira os próximos eventos da SportPlex.</p>

    <section class="lista">
        <?php foreach ($eventos as $evento): ?>
            <article class="card-evento">
                <div class="icone-evento ui-icone">
                    <?= foto_item($evento["icone"], $evento["nome"]) ?>
                </div>

                <div class="info">
                    <h3><?= h($evento["nome"]) ?></h3>
                    <p>
                        <?= h(data_extenso($evento["data_evento"])) ?>
                        às <?= h(hora_curta($evento["horario"])) ?>
                    </p>
                    <small><?= h($evento["descricao"]) ?></small>
                </div>

                <a href="reservas.php" class="botao-reserva-evento">Reservar horário</a>
            </article>
        <?php endforeach; ?>
    </section>

    <div class="convite-reserva">
        <h2>Jogue com seus amigos</h2>
        <p>Escolha uma quadra, marque um horário e organize sua partida na SportPlex.</p>
        <a href="reservas.php" class="botao-reserva-evento">
            Reservar um horário com seus amigos
        </a>
    </div>

<?php elseif ($pagina === "loja"): ?>

    <h1>Loja SportPlex</h1>
    <p class="subtitulo">Encontre produtos para os seus treinos.</p>

    <input type="search" id="busca" placeholder="Buscar produtos..." class="pesquisa">

    <section class="produtos">
        <?php foreach ($produtos as $produto): ?>
            <article class="card-produto">
                <div class="produto-icone ui-icone">
                    <?= foto_item($produto["icone"], $produto["nome"]) ?>
                </div>
                <h3><?= h($produto["nome"]) ?></h3>
                <p class="preco">R$ <?= moeda($produto["preco"]) ?></p>
                <a href="pagamento_loja.php?id=<?= (int)$produto["id"] ?>" class="botao">Comprar</a>
            </article>
        <?php endforeach; ?>
    </section>

<?php else: ?>

    <h1>Espaço Gourmet</h1>
    <p class="subtitulo">
        Um ambiente especial para reunir os amigos enquanto vocês almoçam ou jantam.
    </p>

    <section class="banner gourmet">
        <div>
            <h2>Seu momento de lazer</h2>
            <p>Conforto e qualidade em um só lugar.</p>
        </div>
    </section>

    <a href="reserva_gourmet.php" class="botao">Reservar o Espaço Gourmet</a>

<?php endif; ?>

</main>

<footer>
    <p>
        2026 SportPlex | Site feito pelo: Igor, Ronny, Matheus Miranda,
        Gabriel Brey, Bernardo, Vitoria, Luis Henrique e Murilo Schimidt.
    </p>
</footer>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const busca = document.getElementById("busca");
    const produtos = document.querySelectorAll(".card-produto");

    if (busca) {
        busca.addEventListener("input", function () {
            const pesquisa = busca.value.toLowerCase().trim();

            produtos.forEach(function (produto) {
                const nome = produto.textContent.toLowerCase();
                produto.style.display = nome.includes(pesquisa) ? "" : "none";
            });
        });
    }
});
</script>

</body>
</html>
