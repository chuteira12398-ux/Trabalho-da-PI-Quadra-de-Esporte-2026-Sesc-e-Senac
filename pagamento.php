<?php

require_once "conexao.php";

$codigo = $_GET["plano"] ?? $_POST["plano"] ?? "";
$plano = buscar_um($conexao, "SELECT * FROM planos WHERE codigo = ?", "s", $codigo);
$voltarLink = "planos.php";
$voltarTexto = "Voltar para os planos";
$mensagem = "";
$sucesso = isset($_GET["ok"]) && isset($_SESSION["plano_confirmado"]);

if (!$plano && !$sucesso) {
    header("Location: planos.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!usuario_logado()) {
        header("Location: login.php?voltar=" . urlencode("pagamento.php?plano=" . urlencode($codigo)));
        exit;
    }

    $forma = $_POST["forma_pagamento"] ?? "";

    if (!in_array($forma, formas_pagamento(), true)) {
        $mensagem = "Selecione uma forma de pagamento válida.";
    } else {
        $usuarioId = (int)$_SESSION["usuario_id"];
        $planoId = (int)$plano["id"];
        $valor = (float)$plano["preco"];

        executar(
            $conexao,
            "UPDATE assinaturas SET status = 'Substituída' WHERE usuario_id = ? AND status = 'Ativa'",
            "i",
            $usuarioId
        );

        $assinaturaId = executar(
            $conexao,
            "INSERT INTO assinaturas (usuario_id, plano_id, valor, forma_pagamento, status)
             VALUES (?, ?, ?, ?, 'Ativa')",
            "iids",
            $usuarioId,
            $planoId,
            $valor,
            $forma
        );

        registrar_pagamento($conexao, $usuarioId, "plano", $assinaturaId, $valor, $forma);

        $_SESSION["plano_confirmado"] = [
            "nome" => $plano["nome"],
            "preco" => $valor,
            "forma" => $forma,
            "codigo" => $plano["codigo"]
        ];

        header("Location: pagamento.php?plano=" . urlencode($plano["codigo"]) . "&ok=1");
        exit;
    }
}

if ($sucesso) {
    $nome = $_SESSION["plano_confirmado"]["nome"];
    $preco = $_SESSION["plano_confirmado"]["preco"];
    $formaConfirmada = $_SESSION["plano_confirmado"]["forma"];
} else {
    $nome = $plano["nome"];
    $preco = $plano["preco"];
    $formaConfirmada = "";
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pagamento dos Planos - SportPlex</title>
    <link rel="icon" href="img/logo.png">
    <link rel="stylesheet" href="marca.css">
    <link rel="stylesheet" href="pagamento.css">
</head>
<body>

<?php require "includes/barra.php"; ?>

<div class="container-pagamento">
    <h1>Pagamento do plano</h1>

    <div class="resumo">
        <h2>Resumo do pedido</h2>
        <p>Plano: <?= h($nome) ?></p>
        <p>Preço: R$ <?= moeda($preco) ?></p>
    </div>

    <?php if ($sucesso): ?>
        <p class="mensagem">Pagamento simulado com sucesso. A assinatura foi registrada.</p>
        <p>Plano escolhido: <?= h($nome) ?></p>
        <p>Forma de pagamento: <?= h($formaConfirmada) ?></p>
        <a href="minha_conta.php" class="btn-voltar">Ver em minha conta</a>
    <?php else: ?>
        <?php if (!usuario_logado()): ?>
            <p class="aviso-login">
                Entre na sua conta para assinar o plano.
                <a href="login.php?voltar=<?= urlencode("pagamento.php?plano=" . urlencode($codigo)) ?>">Entrar</a>
            </p>
        <?php endif; ?>

        <?php if ($mensagem !== ""): ?>
            <p class="mensagem-erro"><?= h($mensagem) ?></p>
        <?php endif; ?>

        <form method="POST" action="pagamento.php">
            <input type="hidden" name="plano" value="<?= h($plano["codigo"]) ?>">

            <h2>Forma de pagamento</h2>

            <label>
                <input type="radio" name="forma_pagamento" value="PIX" onclick="mostrarPagamento('pix')" required>
                PIX
            </label>
            <label>
                <input type="radio" name="forma_pagamento" value="Cartão de crédito" onclick="mostrarPagamento('credito')">
                Cartão de crédito
            </label>
            <label>
                <input type="radio" name="forma_pagamento" value="Cartão de débito" onclick="mostrarPagamento('debito')">
                Cartão de débito
            </label>

            <div id="pix" class="detalhes" style="display:none;">
                <h3>Pagamento por PIX</h3>
                <p>QR Code ilustrativo para demonstração escolar.</p>
                <div class="qrcode">PIX<br>SPORTPLEX</div>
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
