<?php

require_once "conexao.php";

if (usuario_logado()) {
    header("Location: index.php");
    exit;
}

$voltar = url_interna($_GET["voltar"] ?? $_POST["voltar"] ?? "index.php");
$erro = "";
$aviso = flash_pegar("ok");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $senha = $_POST["senha"] ?? "";

    $usuario = buscar_um(
        $conexao,
        "SELECT id, nome, email, senha FROM usuarios WHERE email = ?",
        "s",
        $email
    );

    if ($usuario && password_verify($senha, $usuario["senha"])) {
        session_regenerate_id(true);
        $_SESSION["usuario_id"] = (int)$usuario["id"];
        $_SESSION["nome"] = $usuario["nome"];

        header("Location: " . $voltar);
        exit;
    }

    $erro = "E-mail ou senha incorretos.";
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Entrar - SportPlex</title>
    <link rel="icon" href="img/logo.png">
    <link rel="stylesheet" href="acesso.css">
</head>
<body class="pagina-acesso">

<main class="cartao-acesso">
    <img src="img/logo.png" alt="SportPlex" class="logo-acesso">
    <h1>Entrar</h1>
    <p class="subtitulo">Acesse sua conta para reservar, comprar e acompanhar seus pedidos.</p>

    <?php if ($aviso): ?>
        <p class="alerta ok"><?= h($aviso) ?></p>
    <?php endif; ?>

    <?php if ($erro): ?>
        <p class="alerta erro"><?= h($erro) ?></p>
    <?php endif; ?>

    <form method="POST">
        <input type="hidden" name="voltar" value="<?= h($voltar) ?>">

        <label for="email">E-mail</label>
        <input type="email" id="email" name="email" required>

        <label for="senha">Senha</label>
        <input type="password" id="senha" name="senha" required>

        <button type="submit">Entrar</button>
    </form>

    <a class="link-acesso" href="cadastro.php?voltar=<?= urlencode($voltar) ?>">Criar conta</a>
    <a class="link-acesso" href="index.php">Voltar ao início</a>
</main>

</body>
</html>
