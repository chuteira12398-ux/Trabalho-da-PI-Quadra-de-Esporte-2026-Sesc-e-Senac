<?php

require_once "conexao.php";

if (!isset($_SESSION["inscricao_aula"])) {
    header("Location: index.php?pagina=aulas");
    exit;
}

$inscricao = $_SESSION["inscricao_aula"];
$mensagem = "";
$confirmado = isset($_GET["confirmado"]) && isset($_SESSION["pagamento_aula"]);
$voltarLink = "index.php?pagina=aulas";
$voltarTexto = "Voltar para as aulas";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!usuario_logado()) {
        header("Location: login.php?voltar=" . urlencode("pagamento_aula.php"));
        exit;
    }

    $forma = $_POST["forma_pagamento"] ?? "";

    if (!in_array($forma, formas_pagamento(), true)) {
        $mensagem = "Selecione uma forma de pagamento.";
    } else {
        $usuarioId = (int)$_SESSION["usuario_id"];
        $aulaId = (int)$inscricao["aula_id"];
        $dataIso = $inscricao["data_iso"];
        $horario = $inscricao["horario"];
        $participantes = (int)$inscricao["participantes"];

        $ocupadas = buscar_um(
            $conexao,
            "SELECT COALESCE(SUM(participantes), 0) AS total
             FROM inscricoes
             WHERE aula_id = ? AND data_aula = ? AND horario = ? AND status <> 'Cancelada'",
            "iss",
            $aulaId,
            $dataIso,
            $horario
        );

        if ((int)$ocupadas["total"] + $participantes > (int)$inscricao["vagas"]) {
            $mensagem = "Não há vagas suficientes neste horário.";
        } else {
            $valor = (float)$inscricao["valor"];

            $inscricaoId = executar(
                $conexao,
                "INSERT INTO inscricoes
                    (usuario_id, aula_id, data_aula, horario, participantes, valor, forma_pagamento, status)
                 VALUES (?, ?, ?, ?, ?, ?, ?, 'Confirmada')",
                "iissids",
                $usuarioId,
                $aulaId,
                $dataIso,
                $horario,
                $participantes,
                $valor,
                $forma
            );

            registrar_pagamento($conexao, $usuarioId, "aula", $inscricaoId, $valor, $forma);
            $_SESSION["pagamento_aula"] = $forma;

            header("Location: pagamento_aula.php?confirmado=1");
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pagamento da aula - SportPlex</title>
    <link rel="icon" href="img/logo.png">
    <link rel="stylesheet" href="marca.css">
    <link rel="stylesheet" href="aulas.css">
</head>
<body>

<?php require "includes/barra.php"; ?>

<main class="formulario">
    <?php if ($confirmado): ?>
        <h1>Inscrição confirmada</h1>

        <div class="resumo">
            <h2><?= h($inscricao["aula"]) ?></h2>
            <p><strong>Professor:</strong> <?= h($inscricao["professor"]) ?></p>
            <p><strong>Descrição:</strong> <?= h($inscricao["descricao"]) ?></p>
            <p><strong>Dias:</strong> <?= h($inscricao["dias"]) ?></p>
            <p><strong>Data:</strong> <?= h($inscricao["data"]) ?></p>
            <p><strong>Horário:</strong> <?= h($inscricao["horario"]) ?></p>
            <p><strong>Participantes:</strong> <?= (int)$inscricao["participantes"] ?></p>
            <p><strong>Pagamento:</strong> <?= h($_SESSION["pagamento_aula"]) ?></p>
            <p class="preco">Total: R$ <?= moeda($inscricao["valor"]) ?></p>
        </div>

        <p class="sucesso">
            Sua inscrição foi registrada. Este é um pagamento demonstrativo do projeto.
        </p>

        <a href="minha_conta.php" class="botao">Ver em minha conta</a>
        <a href="index.php?pagina=aulas" class="botao">Voltar para as aulas</a>
    <?php else: ?>
        <h1>Finalizar inscrição</h1>

        <div class="resumo">
            <h2>Resumo da inscrição</h2>
            <p><strong>Aula:</strong> <?= h($inscricao["aula"]) ?></p>
            <p><strong>Professor:</strong> <?= h($inscricao["professor"]) ?></p>
            <p><strong>Data:</strong> <?= h($inscricao["data"]) ?></p>
            <p><strong>Horário:</strong> <?= h($inscricao["horario"]) ?></p>
            <p><strong>Participantes:</strong> <?= (int)$inscricao["participantes"] ?></p>
            <p class="preco">Total: R$ <?= moeda($inscricao["valor"]) ?></p>
        </div>

        <?php if (!usuario_logado()): ?>
            <p class="aviso-login">
                Entre na sua conta para confirmar a inscrição.
                <a href="login.php?voltar=<?= urlencode("pagamento_aula.php") ?>">Entrar</a>
            </p>
        <?php endif; ?>

        <?php if ($mensagem): ?>
            <p class="erro"><?= h($mensagem) ?></p>
        <?php endif; ?>

        <form method="POST">
            <h2>Forma de pagamento</h2>
            <?php foreach (formas_pagamento() as $forma): ?>
                <label class="opcao">
                    <input type="radio" name="forma_pagamento" value="<?= h($forma) ?>" required>
                    <?= h($forma) ?>
                </label>
            <?php endforeach; ?>
            <button type="submit">Confirmar inscrição</button>
        </form>

        <p class="aviso">
            Pagamento fictício para demonstração escolar.
            Nenhum dado bancário é solicitado ou armazenado.
        </p>
    <?php endif; ?>
</main>

</body>
</html>
