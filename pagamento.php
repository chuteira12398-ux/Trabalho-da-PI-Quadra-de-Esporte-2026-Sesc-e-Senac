
<?php

$planos = [
    "Basico" => [
        "nome" => "Plano Básico",
        "preco" => 29.99
    ],
    "Padrao" => [
        "nome" => "Plano Padrão",
        "preco" => 49.99
    ],
    "Premium" => [
        "nome" => "Plano Premium",
        "preco" => 79.99
    ]
];

// Recebe o plano escolhido
$codigo = $_GET["plano"] ?? $_POST["plano"] ?? "";
$nomeRecebido = $_GET["nome"] ?? $_POST["nome"] ?? "";

// Aceita tanto o código quanto o nome do plano
$plano = $planos[$codigo] ?? null;

if (!$plano) {
    foreach ($planos as $item) {
        if ($item["nome"] === $nomeRecebido) {
            $plano = $item;
            break;
        }
    }
}

if (!$plano) {
    die("Plano não encontrado. Volte e escolha um plano válido.");
}

$nome = $plano["nome"];
$preco = $plano["preco"];

$mensagem = "";
$forma = "";
$sucesso = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $forma = $_POST["forma_pagamento"] ?? "";

    $formasPermitidas = [
        "PIX",
        "Cartão de crédito",
        "Cartão de débito"
    ];

    if (!in_array($forma, $formasPermitidas, true)) {
        $mensagem = "Selecione uma forma de pagamento válida.";
    } else {
        $mensagem = "Pagamento simulado com sucesso!";
        $sucesso = true;
    }
}

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pagamento dos Planos - SportPlex</title>

    <link rel="stylesheet" href="pagamento.css">
</head>

<body>

<div class="container-pagamento">

    <h1>Pagamento do plano</h1>

    <div class="resumo">

        <h2>Resumo do pedido</h2>

        <p>
            Plano: <?= htmlspecialchars($nome) ?>
        </p>

        <p>
            Preço: R$ <?= number_format($preco, 2, ",", ".") ?>
        </p>

    </div>

    <?php if (!$sucesso): ?>

    <form method="POST" action="pagamento.php">

        <input type="hidden" name="nome"
               value="<?= htmlspecialchars($nome) ?>">

        <h2>Forma de pagamento</h2>

        <label>
            <input type="radio" name="forma_pagamento"
                   value="PIX"
                   <?= $forma == "PIX" ? "checked" : "" ?>
                   onclick="mostrarPagamento('pix')">
            PIX
        </label>

        <label>
            <input type="radio" name="forma_pagamento"
                   value="Cartão de crédito"
                   <?= $forma == "Cartão de crédito" ? "checked" : "" ?>
                   onclick="mostrarPagamento('credito')">
            Cartão de crédito
        </label>

        <label>
            <input type="radio" name="forma_pagamento"
                   value="Cartão de débito"
                   <?= $forma == "Cartão de débito" ? "checked" : "" ?>
                   onclick="mostrarPagamento('debito')">
            Cartão de débito
        </label>

        <div id="pix" class="detalhes" style="display:none;">
            <h3>Pagamento por PIX</h3>
            <p>QR Code ilustrativo para demonstração escolar.</p>

            <div class="qrcode">
                PIX<br>SPORTPLEX
            </div>
        </div>

        <div id="credito" class="detalhes" style="display:none;">
            <h3>Cartão de crédito</h3>
            <p>Pagamento demonstrativo, sem cobrança real.</p>
        </div>

        <div id="debito" class="detalhes" style="display:none;">
            <h3>Cartão de débito</h3>
            <p>Pagamento demonstrativo, sem cobrança real.</p>
        </div>

        <button type="submit">Confirmar pagamento</button>

    </form>

    <?php endif; ?>

    <?php if ($mensagem != ""): ?>

        <p class="mensagem">
            <?= htmlspecialchars($mensagem) ?>
        </p>

    <?php endif; ?>

    <?php if ($sucesso): ?>

        <p>Plano escolhido: <?= htmlspecialchars($nome) ?></p>
        <p>Forma de pagamento: <?= htmlspecialchars($forma) ?></p>

    <?php endif; ?>

    <a href="planos.php" class="btn-voltar">Voltar para os planos</a>

</div>

<script>
function mostrarPagamento(tipo) {

    document.getElementById("pix").style.display = "none";
    document.getElementById("credito").style.display = "none";
    document.getElementById("debito").style.display = "none";

    document.getElementById(tipo).style.display = "block";
}
</script>

</body>
</html>
