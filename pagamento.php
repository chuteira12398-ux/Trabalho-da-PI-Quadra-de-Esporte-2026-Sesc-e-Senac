
<?php
require_once "conexao.php";

$nome = $_GET["nome"] ?? $_POST["nome"] ?? "";
$mensagem = "";
$forma = "";
$preco = 0;

// Buscar o plano no banco pelo nome
$sql = "SELECT nome, preco FROM planos WHERE nome = ?";
$stmt = mysqli_prepare($conexao, $sql);

if (!$stmt) {
    die("Erro ao consultar o plano.");
}

mysqli_stmt_bind_param($stmt, "s", $nome);
mysqli_stmt_execute($stmt);

$resultado = mysqli_stmt_get_result($stmt);
$plano = mysqli_fetch_assoc($resultado);

mysqli_stmt_close($stmt);

if (!$plano) {
    die("Plano não encontrado. Volte e escolha um plano válido.");
}

$nome = $plano["nome"];
$preco = (float)$plano["preco"];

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

        <p>Plano: <?= htmlspecialchars($nome) ?></p>

        <p>
            Preço: R$ <?= number_format($preco, 2, ",", ".") ?>
        </p>

    </div>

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

        <div id="pix" class="detalhes"
             style="display: <?= $forma == "PIX" ? "block" : "none" ?>;">

            <h3>Pagamento por PIX</h3>

            <p>QR Code ilustrativo para demonstração escolar.</p>

            <div class="qrcode">
                PIX<br>SPORTPLEX
            </div>

        </div>

        <div id="credito" class="detalhes"
             style="display: <?= $forma == "Cartão de crédito" ? "block" : "none" ?>;">

            <h3>Cartão de crédito</h3>

            <p>Simulação de pagamento escolar. Não informe dados reais.</p>

        </div>

        <div id="debito" class="detalhes"
             style="display: <?= $forma == "Cartão de débito" ? "block" : "none" ?>;">

            <h3>Cartão de débito</h3>

            <p>Simulação de pagamento escolar. Não informe dados reais.</p>

        </div>

        <button type="submit">Confirmar pagamento</button>

    </form>

    <?php if ($mensagem != ""): ?>

        <p class="mensagem">
            <?= htmlspecialchars($mensagem) ?>
        </p>

    <?php endif; ?>

    <a href="planos.php">Voltar para os planos</a>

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
