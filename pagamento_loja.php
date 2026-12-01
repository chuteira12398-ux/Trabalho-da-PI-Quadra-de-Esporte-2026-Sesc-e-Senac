<?php

require_once "conexao.php";

$id = (int)($_GET["id"] ?? $_POST["id"] ?? 0);
$produto = buscar_um($conexao, "SELECT * FROM produtos WHERE id = ?", "i", $id);
$voltarLink = "index.php?pagina=loja";
$voltarTexto = "Voltar para a loja";
$mensagem = "";
$sucesso = isset($_GET["ok"]) && isset($_SESSION["pedido_confirmado"]);

if (!$produto && !$sucesso) {
    header("Location: index.php?pagina=loja");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!usuario_logado()) {
        header("Location: login.php?voltar=" . urlencode("pagamento_loja.php?id=" . $id));
        exit;
    }

    $forma = $_POST["forma_pagamento"] ?? "";

    if (!in_array($forma, formas_pagamento(), true)) {
        $mensagem = "Selecione uma forma de pagamento.";
    } else {
        $usuarioId = (int)$_SESSION["usuario_id"];
        $valor = (float)$produto["preco"];

        $pedidoId = executar(
            $conexao,
            "INSERT INTO pedidos (usuario_id, produto_id, valor, forma_pagamento, status)
             VALUES (?, ?, ?, ?, 'Pago')",
            "iids",
            $usuarioId,
            (int)$produto["id"],
            $valor,
            $forma
        );

        registrar_pagamento($conexao, $usuarioId, "loja", $pedidoId, $valor, $forma);

        $_SESSION["pedido_confirmado"] = [
            "nome" => $produto["nome"],
            "preco" => $valor,
            "forma" => $forma,
            "id" => (int)$produto["id"]
        ];

        header("Location: pagamento_loja.php?id=" . (int)$produto["id"] . "&ok=1");
        exit;
    }
}

if ($sucesso) {
    $nome = $_SESSION["pedido_confirmado"]["nome"];
    $preco = $_SESSION["pedido_confirmado"]["preco"];
    $formaConfirmada = $_SESSION["pedido_confirmado"]["forma"];
} else {
    $nome = $produto["nome"];
    $preco = $produto["preco"];
    $formaConfirmada = "";
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pagamento da Loja - SportPlex</title>
    <link rel="icon" href="img/logo.png">
    <link rel="stylesheet" href="marca.css">
    <link rel="stylesheet" href="pagamento_loja.css">
</head>
<body>

<?php require "includes/barra.php"; ?>

<div class="container-pagamento">
    <h1>Finalizar compra</h1>

    <div class="resumo">
        <h2>Resumo do pedido</h2>
        <p>Produto: <?= h($nome) ?></p>
        <p>Preço: R$ <?= moeda($preco) ?></p>
    </div>

    <?php if ($sucesso): ?>
        <p class="mensagem">
            Compra simulada com sucesso via <?= h($formaConfirmada) ?>.
            O pedido foi salvo no banco.
        </p>
        <a href="minha_conta.php">Ver em minha conta</a>
    <?php else: ?>
        <?php if (!usuario_logado()): ?>
            <p class="aviso-login">
                Entre na sua conta para concluir a compra.
                <a href="login.php?voltar=<?= urlencode("pagamento_loja.php?id=" . $id) ?>">Entrar</a>
            </p>
        <?php endif; ?>

        <?php if ($mensagem !== ""): ?>
            <p class="mensagem-erro"><?= h($mensagem) ?></p>
        <?php endif; ?>

        <form method="POST" action="pagamento_loja.php">
            <input type="hidden" name="id" value="<?= (int)$produto["id"] ?>">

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
                <p>Campos fictícios para demonstração. Nada é armazenado.</p>
                <label>Número fictício do cartão</label>
                <input type="text" placeholder="0000 0000 0000 0000" autocomplete="off">
                <label>Nome fictício do titular</label>
                <input type="text" placeholder="NOME DE EXEMPLO" autocomplete="off">
                <label>Validade fictícia</label>
                <input type="text" placeholder="MM/AA" autocomplete="off">
                <label>Código fictício</label>
                <input type="text" placeholder="000" autocomplete="off">
            </div>

            <div id="debito" class="detalhes" style="display:none;">
                <h3>Cartão de débito</h3>
                <p>Campos fictícios para demonstração. Nada é armazenado.</p>
                <label>Número fictício do cartão</label>
                <input type="text" placeholder="0000 0000 0000 0000" autocomplete="off">
                <label>Nome fictício do titular</label>
                <input type="text" placeholder="NOME DE EXEMPLO" autocomplete="off">
                <label>Validade fictícia</label>
                <input type="text" placeholder="MM/AA" autocomplete="off">
                <label>Código fictício</label>
                <input type="text" placeholder="000" autocomplete="off">
            </div>

            <button type="submit">Confirmar compra</button>
        </form>
    <?php endif; ?>

    <a href="index.php?pagina=loja">Voltar para a loja</a>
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
