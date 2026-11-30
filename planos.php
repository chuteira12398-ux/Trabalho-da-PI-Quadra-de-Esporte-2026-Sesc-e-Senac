
<?php
require_once "conexao.php";

$erro = "";

$sql = "SELECT * FROM planos ORDER BY id ASC";
$resultado = mysqli_query($conexao, $sql);

if (!$resultado) {
    $erro = "Não foi possível carregar os planos.";
}

$beneficiosPlanos = [
    "Plano Básico" => [
        "Acesso à musculação",
        "Equipamentos básicos",
        "Suporte ao cliente"
    ],
    "Plano Padrão" => [
        "Acesso à musculação, natação e aulas em grupo",
        "Participação em aulas",
        "Suporte ao cliente"
    ],
    "Plano Premium" => [
        "Acesso completo",
        "Todas as atividades",
        "Benefícios exclusivos"
    ]
];
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Planos - SportPlex</title>
    <link rel="stylesheet" href="planos.css">
</head>

<body>

<header class="cabecalho-planos">
    <h1>SP SPORTPLEX</h1>
    <a href="paginainicial.php">Voltar ao início</a>
</header>

<main class="container-planos">

    <h1 class="titulo-planos">Nossos Planos</h1>

    <p class="descricao-planos">
        Escolha o plano ideal para você!
    </p>

    <?php if ($erro != ""): ?>

        <p><?= htmlspecialchars($erro) ?></p>

    <?php elseif (mysqli_num_rows($resultado) > 0): ?>

        <div class="grade-planos">

            <?php while ($plano = mysqli_fetch_assoc($resultado)): ?>

                <div class="card-plano">

                    <h2>
                        <?= htmlspecialchars($plano["nome"]) ?>
                    </h2>

                    <p class="preco-plano">
                        R$ <?= number_format((float)$plano["preco"], 2, ",", ".") ?>
                    </p>

                    <p>
                        <?= htmlspecialchars($plano["descricao"]) ?>
                    </p>

                    <ul>
                        <?php
                        $nomePlano = $plano["nome"];

                        if (isset($beneficiosPlanos[$nomePlano])):
                            foreach ($beneficiosPlanos[$nomePlano] as $beneficio):
                        ?>
                            <li>
                                <?= htmlspecialchars($beneficio) ?>
                            </li>
                        <?php
                            endforeach;
                        endif;
                        ?>
                    </ul>

                    <a
                        href="pagamento.php?id=<?= (int)$plano["id"] ?>"
                        class="btn-plano">
                        Escolher plano
                    </a>

                </div>

            <?php endwhile; ?>

        </div>

    <?php else: ?>

        <p>Nenhum plano cadastrado.</p>

    <?php endif; ?>

</main>

<footer class="rodape-planos">
    <p>© 2026 SportPlex. Todos os direitos reservados.</p>
</footer>

</body>
</html>
