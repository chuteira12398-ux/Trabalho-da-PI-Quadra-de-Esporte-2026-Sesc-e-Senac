<?php

require_once "conexao.php";
require_once "includes/icones.php";

$erro = "";
$quadras = buscar_todos(
    $conexao,
    "SELECT * FROM quadras WHERE disponivel = 1 ORDER BY id"
);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $quadraId = (int)($_POST["quadra_id"] ?? 0);
    $data = $_POST["data"] ?? "";
    $horario = $_POST["horario"] ?? "";
    $duracao = (int)($_POST["duracao"] ?? 1);
    $participantes = (int)($_POST["participantes"] ?? 0);
    $itens = $_POST["equipamentos"] ?? [];

    $quadra = buscar_um(
        $conexao,
        "SELECT * FROM quadras WHERE id = ? AND disponivel = 1",
        "i",
        $quadraId
    );

    $horariosValidos = [];
    for ($hora = 7; $hora <= 21; $hora++) {
        $horariosValidos[] = sprintf("%02d:00", $hora);
    }

    if (!$quadra) {
        $erro = "Escolha uma quadra válida.";
    } elseif (!in_array($duracao, [1, 2, 3], true)) {
        $erro = "Escolha uma duração válida.";
    } elseif ($participantes < 2 || $participantes > 30) {
        $erro = "Informe entre 2 e 30 participantes.";
    } elseif (!$data || !in_array($horario, $horariosValidos, true)) {
        $erro = "Informe a data e o horário.";
    } else {
        $inicio = DateTime::createFromFormat("Y-m-d H:i", $data . " " . $horario);

        if (!$inicio || $inicio <= new DateTime()) {
            $erro = "Escolha uma data e horário futuros.";
        } else {
            $fim = clone $inicio;
            $fim->modify("+$duracao hours");

            $permitidos = ["Bolas", "Chuteiras", "Coletes"];
            $selecionados = [];

            if (is_array($itens)) {
                foreach ($itens as $item) {
                    if (in_array($item, $permitidos, true)) {
                        $selecionados[] = $item;
                    }
                }
            }

            $_SESSION["reserva_pendente"] = [
                "quadra_id" => (int)$quadra["id"],
                "quadra" => $quadra["nome"],
                "data" => $inicio->format("d/m/Y"),
                "data_iso" => $inicio->format("Y-m-d"),
                "inicio" => $inicio->format("H:i"),
                "fim" => $fim->format("H:i"),
                "duracao" => $duracao,
                "participantes" => $participantes,
                "equipamentos" => implode(", ", $selecionados),
                "valor" => (float)$quadra["preco"] * $duracao
            ];

            header("Location: pagamento_reserva.php");
            exit;
        }
    }
}

$hoje = date("Y-m-d");
$voltarLink = "index.php?pagina=eventos";
$voltarTexto = "Voltar para os eventos";
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservar Quadra - SportPlex</title>
    <link rel="icon" href="img/logo.png">
    <link rel="stylesheet" href="marca.css">
    <link rel="stylesheet" href="reservas.css">
</head>
<body>

<?php require "includes/barra.php"; ?>

<div class="container">
    <h1>Reserve sua quadra</h1>
    <p class="subtitulo">Escolha o esporte, convide seus amigos e marque sua partida.</p>

    <?php if ($erro !== ""): ?>
        <p class="erro"><?= h($erro) ?></p>
    <?php endif; ?>

    <form method="POST">
        <h2>Escolha sua quadra</h2>

        <div class="quadras">
            <?php foreach ($quadras as $quadra): ?>
                <label class="card-quadra">
                    <input type="radio" name="quadra_id" value="<?= (int)$quadra["id"] ?>" required>
                    <span class="ui-icone"><?= foto_item($quadra["icone"], $quadra["nome"]) ?></span>
                    <strong><?= h($quadra["nome"]) ?></strong>
                    <span class="preco-quadra">R$ <?= moeda($quadra["preco"]) ?> por hora</span>
                    <small><?= h($quadra["descricao"]) ?></small>
                </label>
            <?php endforeach; ?>
        </div>

        <h2>Data e horário</h2>

        <div class="campos">
            <div>
                <label>Data da reserva</label>
                <input type="date" name="data" min="<?= h($hoje) ?>" required>
            </div>

            <div>
                <label>Horário de início</label>
                <select name="horario" required>
                    <option value="">Escolha um horário</option>
                    <?php for ($hora = 7; $hora <= 21; $hora++): ?>
                        <option value="<?= sprintf("%02d:00", $hora) ?>">
                            <?= sprintf("%02d:00", $hora) ?>
                        </option>
                    <?php endfor; ?>
                </select>
            </div>

            <div>
                <label>Duração</label>
                <select name="duracao" required>
                    <option value="1">1 hora</option>
                    <option value="2">2 horas</option>
                    <option value="3">3 horas</option>
                </select>
            </div>

            <div>
                <label>Quantidade de jogadores</label>
                <input type="number" name="participantes" min="2" max="30" value="10" required>
            </div>
        </div>

        <h2>Equipamentos</h2>

        <div class="opcoes">
            <label>
                <input type="checkbox" name="equipamentos[]" value="Bolas">
                Bolas
            </label>
            <label>
                <input type="checkbox" name="equipamentos[]" value="Chuteiras">
                Chuteiras
            </label>
            <label>
                <input type="checkbox" name="equipamentos[]" value="Coletes">
                Coletes
            </label>
        </div>

        <p class="aviso">Valores demonstrativos para o projeto SportPlex.</p>
        <button type="submit">Continuar para pagamento</button>
    </form>
</div>

</body>
</html>
