<?php

require_once "conexao.php";

if (usuario_logado()) {
    header("Location: index.php");
    exit;
}

$voltar = url_interna($_GET["voltar"] ?? $_POST["voltar"] ?? "index.php");
$erro = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome = trim($_POST["nome"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $senha = $_POST["senha"] ?? "";
    $tamanhoNome = contar_caracteres_utf8($nome);

    if ($nome === "" || $tamanhoNome === false || $tamanhoNome > 100 || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($senha) < 8) {
        $erro = "Preencha os campos corretamente. A senha precisa ter pelo menos 8 caracteres.";
    } else {
        $existente = buscar_um(
            $conexao,
            "SELECT id FROM usuarios WHERE email = ?",
            "s",
            $email
        );

        if ($existente) {
            $erro = "Este e-mail já está cadastrado.";
        } else {
            $hash = password_hash($senha, PASSWORD_DEFAULT);

            executar(
                $conexao,
                "INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)",
                "sss",
                $nome,
                $email,
                $hash
            );

            flash("ok", "Conta criada. Entre com o seu e-mail e senha.");
            header("Location: login.php?voltar=" . urlencode($voltar));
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
    <title>Criar conta - SportPlex</title>
    <link rel="icon" href="img/logo.png">
    <link rel="stylesheet" href="acesso.css">
</head>
<body class="pagina-acesso">

<main class="cartao-acesso">
    <img src="img/logo.png" alt="SportPlex" class="logo-acesso">
    <h1>Criar conta</h1>
    <p class="subtitulo">Cadastre-se para usar as quadras, as aulas, a loja e o espaço gourmet.</p>

    <?php if ($erro): ?>
        <p class="alerta erro"><?= h($erro) ?></p>
    <?php endif; ?>

    <form method="POST">
        <input type="hidden" name="voltar" value="<?= h($voltar) ?>">

        <label for="nome">Nome completo</label>
        <input type="text" id="nome" name="nome" maxlength="100" required>

        <label for="email">E-mail</label>
        <input type="email" id="email" name="email" required>

        <label for="senha">Senha</label>
        <input type="password" id="senha" name="senha" minlength="8" required>

        <button type="submit">Cadastrar</button>
    </form>

    <a class="link-acesso" href="login.php?voltar=<?= urlencode($voltar) ?>">Já tenho uma conta</a>
    <a class="link-acesso" href="index.php">Voltar ao início</a>
</main>

</body>
</html>
