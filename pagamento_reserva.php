<?php

require_once "conexao.php";

$voltarLink = "reservas.php";
$voltarTexto = "Voltar para a reserva";

if (!isset($_SESSION["reserva_pendente"]) && isset($_GET["ok"], $_SESSION["reserva_confirmada"])) {
    $reserva = $_SESSION["reserva_confirmada"];
    $confirmada = true;
} elseif (!isset($_SESSION["reserva_pendente"])) {
    header("Location: reservas.php");
    exit;
} else {
    $reserva = $_SESSION["reserva_pendente"];
    $confirmada = false;
}

$erro = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!usuario_logado()) {
        header("Location: login.php?voltar=" . urlencode("pagamento_reserva.php"));
        exit;
    }

    $forma = $_POST["forma_pagamento"] ?? "";

    if (!in_array($forma, formas_pagamento(), true)) {
        $erro = "Selecione uma forma de pagamento.";
    } else {
        $usuarioId = (int)$_SESSION["usuario_id"];
        $duracao = (int)$reserva["duracao"];
        $inicio = $reserva["inicio"];
        $dataIso = $reserva["data_iso"];
        $quadraId = (int)$reserva["quadra_id"];

        $choque = buscar_um(
            $conexao,
            "SELECT id FROM reservas
             WHERE quadra_id = ?
               AND data_reserva = ?
               AND status <> 'Cancelada'
               AND horario < ADDTIME(?, SEC_TO_TIME(? * 3600))
               AND ADDTIME(horario, SEC_TO_TIME(duracao * 3600)) > ?",
            "issis",
            $quadraId,
            $dataIso,
            $inicio,
            $duracao,
            $inicio
        );

        if ($choque) {
            $erro = "Este horário já está reservado. Escolha outro.";
        } else {
            $valor = (float)$reserva["valor"];
            $participantes = (int)$reserva["participantes"];
            $equipamentos = $reserva["equipamentos"];

            $reservaId = executar(
                $conexao,
                "INSERT INTO reservas
                    (usuario_id, quadra_id, data_reserva, horario, duracao, participantes, equipamentos, valor, forma_pagamento, status)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'Confirmada')",
                "iissiisds",
                $usuarioId,
                $quadraId,
                $dataIso,
                $inicio,
                $duracao,
                $participantes,
                $equipamentos,
                $valor,
                $forma
            );

            registrar_pagamento($conexao, $usuarioId, "reserva", $reservaId, $valor, $forma);

            $_SESSION["reserva_confirmada"] = $reserva;
            $_SESSION["reserva_confirmada"]["pagamento"] = $forma;
            unset($_SESSION["reserva_pendente"]);

            header("Location: pagamento_reserva.php?ok=1");
            exit;
        }
    }
}

if (isset($_GET["ok"], $_SESSION["reserva_confirmada"])) {
    $reserva = $_SESSION["reserva_confirmada"];
    $confirmada = true;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pagamento da Reserva - SportPlex</title>
    <link rel="icon" href="img/logo.png">
    <link rel="stylesheet" href="marca.css">
    <link rel="stylesheet" href="pagamento_reserva.css">
    <style>
        body {
            background: #f3f6fc;
            font-family: Arial, sans-serif;
            color: #172b4d;
            margin: 0;
        }
        .container-pagamento {
            max-width: 650px;
            margin: 40px auto;
            padding: 30px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }
        h1, h2 { color: #303f98; }
        .resumo {
            background: #f3f6fc;
            padding: 20px;
            border-radius: 10px;
            margin: 20px 0;
            line-height: 1.8;
        }
        .opcao {
            display: block;
            padding: 15px;
            margin: 12px 0;
            border: 1px solid #d5dbea;
            border-radius: 8px;
            cursor: pointer;
        }
        button {
            width: 100%;
            padding: 14px;
            background: #303f98;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            margin-top: 20px;
        }
        button:hover { background: #202e78; }
        .mensagem {
            background: #dcfce7;
            color: #166534;
            padding: 18px;
            border-radius: 8px;
            margin: 20px 0;
        }
        .erro {
            background: #fee2e2;
            color: #991b1b;
            padding: 15px;
            border-radius: 8px;
        }
    </style>
</head>
<body>

<?php require "includes/barra.php"; ?>

<div class="container-pagamento">
    <h1>Finalizar reserva</h1>

    <div class="resumo">
        <h2>Resumo da reserva</h2>
        <p><strong>Quadra:</strong> <?= h($reserva["quadra"]) ?></p>
        <p><strong>Data:</strong> <?= h($reserva["data"]) ?></p>
        <p>
            <strong>Horário:</strong>
            <?= h($reserva["inicio"]) ?> até <?= h($reserva["fim"]) ?>
        </p>
        <p><strong>Participantes:</strong> <?= (int)$reserva["participantes"] ?></p>
        <p><strong>Equipamentos:</strong> <?= h($reserva["equipamentos"] ?: "Nenhum") ?></p>
        <h2>Valor: R$ <?= moeda($reserva["valor"]) ?></h2>
    </div>

    <?php if ($confirmada): ?>
        <div class="mensagem">
            <h2>Reserva confirmada com sucesso.</h2>
            <p>Forma de pagamento: <?= h($reserva["pagamento"]) ?></p>
            <p>Nenhum pagamento real foi realizado. O registro foi salvo no banco.</p>
        </div>
        <a class="voltar-barra" href="minha_conta.php">Ver em minha conta</a>
    <?php else: ?>
        <?php if (!usuario_logado()): ?>
            <p class="aviso-login">
                Entre na sua conta para confirmar a reserva.
                <a href="login.php?voltar=<?= urlencode("pagamento_reserva.php") ?>">Entrar</a>
            </p>
        <?php endif; ?>

        <?php if ($erro): ?>
            <p class="erro"><?= h($erro) ?></p>
        <?php endif; ?>

        <form method="POST">
            <h2>Forma de pagamento</h2>

            <?php foreach (formas_pagamento() as $forma): ?>
                <label class="opcao">
                    <input type="radio" name="forma_pagamento" value="<?= h($forma) ?>" required>
                    <?= h($forma) ?>
                </label>
            <?php endforeach; ?>

            <p>Pagamento demonstrativo. Nenhum valor será cobrado.</p>
            <button type="submit">Confirmar pagamento</button>
        </form>
    <?php endif; ?>
</div>

</body>
</html>
