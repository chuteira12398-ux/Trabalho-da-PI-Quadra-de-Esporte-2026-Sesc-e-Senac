<?php

require_once "conexao.php";

$id = (int)($_GET["id"] ?? $_POST["id"] ?? 0);
$aula = buscar_um($conexao, "SELECT * FROM aulas WHERE id = ?", "i", $id);

if (!$aula) {
    header("Location: index.php?pagina=aulas");
    exit;
}

$horarios = array_values(array_filter(array_map("trim", explode(",", $aula["horarios"]))));
$erro = "";
$hoje = date("Y-m-d");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $data = $_POST["data"] ?? "";
    $horario = $_POST["horario"] ?? "";
    $participantes = (int)($_POST["participantes"] ?? 0);

    $dataHora = DateTime::createFromFormat("Y-m-d H:i", $data . " " . $horario);

    if (!$dataHora || $dataHora <= new DateTime()) {
        $erro = "Escolha uma data e horário futuros.";
    } elseif (!in_array($horario, $horarios, true)) {
        $erro = "Escolha um horário válido.";
    } elseif ($participantes < 1 || $participantes > 5) {
        $erro = "Escolha entre 1 e 5 participantes.";
    } else {
        $_SESSION["inscricao_aula"] = [
            "aula_id" => (int)$aula["id"],
            "aula" => $aula["nome"],
            "professor" => $aula["professor"],
            "descricao" => $aula["descricao"],
            "dias" => $aula["dias"],
            "vagas" => (int)$aula["vagas"],
            "data" => $dataHora->format("d/m/Y"),
            "data_iso" => $dataHora->format("Y-m-d"),
            "horario" => $horario,
            "participantes" => $participantes,
            "valor" => (float)$aula["preco"] * $participantes
        ];

        unset($_SESSION["pagamento_aula"]);
        header("Location: pagamento_aula.php");
        exit;
    }
}

$voltarLink = "index.php?pagina=aulas";
$voltarTexto = "Voltar para as aulas";
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agendar aula - SportPlex</title>
    <link rel="icon" href="img/logo.png">
    <link rel="stylesheet" href="marca.css">
    <link rel="stylesheet" href="aulas.css">
</head>
<body>

<?php require "includes/barra.php"; ?>

<main class="formulario">
    <h1>Agende sua aula</h1>

    <div class="resumo">
        <h2><?= h($aula["nome"]) ?></h2>
        <p><strong>Professor:</strong> <?= h($aula["professor"]) ?></p>
        <p><?= h($aula["descricao"]) ?></p>
        <p><strong>Dias:</strong> <?= h($aula["dias"]) ?></p>
        <p><strong>Vagas por horário:</strong> <?= (int)$aula["vagas"] ?></p>
        <p><strong>Valor por participante:</strong> R$ <?= moeda($aula["preco"]) ?></p>
    </div>

    <?php if ($erro): ?>
        <p class="erro"><?= h($erro) ?></p>
    <?php endif; ?>

    <form method="POST" action="inscricao_aulas.php?id=<?= (int)$aula["id"] ?>">
        <input type="hidden" name="id" value="<?= (int)$aula["id"] ?>">

        <label>Escolha a data:</label>
        <input type="date" name="data" min="<?= h($hoje) ?>" required>

        <label>Escolha o horário:</label>
        <select name="horario" required>
            <option value="">Selecione</option>
            <?php foreach ($horarios as $horario): ?>
                <option value="<?= h($horario) ?>"><?= h($horario) ?></option>
            <?php endforeach; ?>
        </select>

        <label>Quantidade de participantes:</label>
        <input type="number" name="participantes" min="1" max="5" value="1" required>

        <button type="submit">Continuar para pagamento</button>
    </form>
</main>

</body>
</html>
