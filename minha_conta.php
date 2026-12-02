<?php

require_once "conexao.php";
exigir_login();

$usuarioId = (int)$_SESSION["usuario_id"];
$pagina = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $acao = $_POST["acao"] ?? "";

    if ($acao === "salvar_nome") {
        $nome = trim($_POST["nome"] ?? "");
        $tamanhoNome = contar_caracteres_utf8($nome);

        if ($nome === "" || $tamanhoNome === false || $tamanhoNome > 100) {
            flash("erro", "Informe um nome válido.");
        } else {
            executar(
                $conexao,
                "UPDATE usuarios SET nome = ? WHERE id = ?",
                "si",
                $nome,
                $usuarioId
            );
            $_SESSION["nome"] = $nome;
            flash("ok", "Nome atualizado.");
        }
    }

    if ($acao === "salvar_senha") {
        $atual = $_POST["senha_atual"] ?? "";
        $nova = $_POST["senha_nova"] ?? "";
        $confirma = $_POST["senha_confirma"] ?? "";
        $usuario = buscar_um($conexao, "SELECT senha FROM usuarios WHERE id = ?", "i", $usuarioId);

        if (!$usuario || !password_verify($atual, $usuario["senha"])) {
            flash("erro", "A senha atual está incorreta.");
        } elseif (strlen($nova) < 8) {
            flash("erro", "A nova senha precisa ter pelo menos 8 caracteres.");
        } elseif ($nova !== $confirma) {
            flash("erro", "A confirmação da senha não confere.");
        } else {
            $hash = password_hash($nova, PASSWORD_DEFAULT);
            executar(
                $conexao,
                "UPDATE usuarios SET senha = ? WHERE id = ?",
                "si",
                $hash,
                $usuarioId
            );
            flash("ok", "Senha atualizada.");
        }
    }

    if ($acao === "cancelar_reserva") {
        $id = (int)($_POST["id"] ?? 0);
        executar(
            $conexao,
            "UPDATE reservas SET status = 'Cancelada' WHERE id = ? AND usuario_id = ?",
            "ii",
            $id,
            $usuarioId
        );
        flash("ok", "Reserva cancelada.");
    }

    if ($acao === "excluir_reserva") {
        $id = (int)($_POST["id"] ?? 0);
        executar(
            $conexao,
            "DELETE FROM reservas WHERE id = ? AND usuario_id = ?",
            "ii",
            $id,
            $usuarioId
        );
        flash("ok", "Reserva excluída.");
    }

    if ($acao === "excluir_inscricao") {
        $id = (int)($_POST["id"] ?? 0);
        executar(
            $conexao,
            "DELETE FROM inscricoes WHERE id = ? AND usuario_id = ?",
            "ii",
            $id,
            $usuarioId
        );
        flash("ok", "Inscrição excluída.");
    }

    if ($acao === "excluir_gourmet") {
        $id = (int)($_POST["id"] ?? 0);
        executar(
            $conexao,
            "DELETE FROM reservas_gourmet WHERE id = ? AND usuario_id = ?",
            "ii",
            $id,
            $usuarioId
        );
        flash("ok", "Reserva do espaço gourmet excluída.");
    }

    if ($acao === "cancelar_assinatura") {
        $id = (int)($_POST["id"] ?? 0);
        executar(
            $conexao,
            "UPDATE assinaturas SET status = 'Cancelada' WHERE id = ? AND usuario_id = ?",
            "ii",
            $id,
            $usuarioId
        );
        flash("ok", "Assinatura cancelada.");
    }

    if ($acao === "excluir_conta") {
        $senha = $_POST["senha"] ?? "";
        $usuario = buscar_um($conexao, "SELECT senha FROM usuarios WHERE id = ?", "i", $usuarioId);

        if (!$usuario || !password_verify($senha, $usuario["senha"])) {
            flash("erro", "Senha incorreta. A conta não foi excluída.");
        } else {
            executar($conexao, "DELETE FROM usuarios WHERE id = ?", "i", $usuarioId);
            $_SESSION = [];
            session_destroy();
            header("Location: index.php");
            exit;
        }
    }

    header("Location: minha_conta.php");
    exit;
}

$usuario = buscar_um(
    $conexao,
    "SELECT nome, email, criado_em FROM usuarios WHERE id = ?",
    "i",
    $usuarioId
);

$reservas = buscar_todos(
    $conexao,
    "SELECT r.*, q.nome AS quadra
     FROM reservas r
     INNER JOIN quadras q ON q.id = r.quadra_id
     WHERE r.usuario_id = ?
     ORDER BY r.data_reserva DESC, r.horario DESC",
    "i",
    $usuarioId
);

$inscricoes = buscar_todos(
    $conexao,
    "SELECT i.*, a.nome AS aula
     FROM inscricoes i
     INNER JOIN aulas a ON a.id = i.aula_id
     WHERE i.usuario_id = ?
     ORDER BY i.data_aula DESC",
    "i",
    $usuarioId
);

$pedidos = buscar_todos(
    $conexao,
    "SELECT p.*, pr.nome AS produto
     FROM pedidos p
     INNER JOIN produtos pr ON pr.id = p.produto_id
     WHERE p.usuario_id = ?
     ORDER BY p.criado_em DESC",
    "i",
    $usuarioId
);

$gourmet = buscar_todos(
    $conexao,
    "SELECT * FROM reservas_gourmet WHERE usuario_id = ? ORDER BY data_reserva DESC",
    "i",
    $usuarioId
);

$assinaturas = buscar_todos(
    $conexao,
    "SELECT a.*, pl.nome AS plano
     FROM assinaturas a
     INNER JOIN planos pl ON pl.id = a.plano_id
     WHERE a.usuario_id = ?
     ORDER BY a.criado_em DESC",
    "i",
    $usuarioId
);

$ok = flash_pegar("ok");
$erro = flash_pegar("erro");
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Minha conta - SportPlex</title>
    <link rel="icon" href="img/logo.png">
    <link rel="stylesheet" href="marca.css">
    <link rel="stylesheet" href="paginainicial.css">
    <link rel="stylesheet" href="acesso.css">
</head>
<body>

<?php require "includes/topo.php"; ?>

<main class="conta">
    <h1>Minha conta</h1>
    <p class="subtitulo">Consulte, atualize ou exclua os seus registros.</p>

    <?php if ($ok): ?>
        <p class="alerta ok"><?= h($ok) ?></p>
    <?php endif; ?>

    <?php if ($erro): ?>
        <p class="alerta erro"><?= h($erro) ?></p>
    <?php endif; ?>

    <div class="grade-conta">
        <section class="painel-conta">
            <h2>Dados pessoais</h2>
            <p>E-mail: <?= h($usuario["email"] ?? "") ?></p>
            <form method="POST">
                <input type="hidden" name="acao" value="salvar_nome">
                <label for="nome">Nome</label>
                <input type="text" id="nome" name="nome" maxlength="100" value="<?= h($usuario["nome"] ?? "") ?>" required>
                <button class="btn-conta" type="submit">Salvar nome</button>
            </form>
        </section>

        <section class="painel-conta">
            <h2>Alterar senha</h2>
            <form method="POST">
                <input type="hidden" name="acao" value="salvar_senha">
                <label for="senha_atual">Senha atual</label>
                <input type="password" id="senha_atual" name="senha_atual" required>
                <label for="senha_nova">Nova senha</label>
                <input type="password" id="senha_nova" name="senha_nova" minlength="8" required>
                <label for="senha_confirma">Confirmar nova senha</label>
                <input type="password" id="senha_confirma" name="senha_confirma" minlength="8" required>
                <button class="btn-conta" type="submit">Atualizar senha</button>
            </form>
        </section>
    </div>

    <section class="painel-conta">
        <h2>Reservas de quadra</h2>
        <?php if (!$reservas): ?>
            <p class="vazio">Você ainda não tem reservas.</p>
        <?php endif; ?>
        <div class="lista-conta">
            <?php foreach ($reservas as $reserva): ?>
                <article class="item-conta">
                    <strong><?= h($reserva["quadra"]) ?></strong>
                    <span class="status"><?= h($reserva["status"]) ?></span>
                    <p>
                        <?= h(data_curta($reserva["data_reserva"])) ?>
                        às <?= h(hora_curta($reserva["horario"])) ?>
                        · <?= (int)$reserva["duracao"] ?>h
                        · <?= (int)$reserva["participantes"] ?> jogadores
                    </p>
                    <p>R$ <?= moeda($reserva["valor"]) ?> · <?= h($reserva["forma_pagamento"]) ?></p>
                    <div class="acoes-conta">
                        <?php if ($reserva["status"] !== "Cancelada"): ?>
                            <form method="POST">
                                <input type="hidden" name="acao" value="cancelar_reserva">
                                <input type="hidden" name="id" value="<?= (int)$reserva["id"] ?>">
                                <button class="btn-secundario" type="submit">Cancelar</button>
                            </form>
                        <?php endif; ?>
                        <form method="POST" onsubmit="return confirm('Excluir esta reserva?');">
                            <input type="hidden" name="acao" value="excluir_reserva">
                            <input type="hidden" name="id" value="<?= (int)$reserva["id"] ?>">
                            <button class="btn-perigo" type="submit">Excluir</button>
                        </form>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="painel-conta">
        <h2>Inscrições em aulas</h2>
        <?php if (!$inscricoes): ?>
            <p class="vazio">Você ainda não se inscreveu em aulas.</p>
        <?php endif; ?>
        <div class="lista-conta">
            <?php foreach ($inscricoes as $inscricao): ?>
                <article class="item-conta">
                    <strong><?= h($inscricao["aula"]) ?></strong>
                    <span class="status"><?= h($inscricao["status"]) ?></span>
                    <p>
                        <?= h(data_curta($inscricao["data_aula"])) ?>
                        às <?= h(hora_curta($inscricao["horario"])) ?>
                        · <?= (int)$inscricao["participantes"] ?> participante(s)
                    </p>
                    <p>R$ <?= moeda($inscricao["valor"]) ?> · <?= h($inscricao["forma_pagamento"]) ?></p>
                    <div class="acoes-conta">
                        <form method="POST" onsubmit="return confirm('Excluir esta inscrição?');">
                            <input type="hidden" name="acao" value="excluir_inscricao">
                            <input type="hidden" name="id" value="<?= (int)$inscricao["id"] ?>">
                            <button class="btn-perigo" type="submit">Excluir</button>
                        </form>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="painel-conta">
        <h2>Pedidos da loja</h2>
        <?php if (!$pedidos): ?>
            <p class="vazio">Você ainda não fez compras.</p>
        <?php endif; ?>
        <div class="lista-conta">
            <?php foreach ($pedidos as $pedido): ?>
                <article class="item-conta">
                    <strong><?= h($pedido["produto"]) ?></strong>
                    <span class="status"><?= h($pedido["status"]) ?></span>
                    <p>R$ <?= moeda($pedido["valor"]) ?> · <?= h($pedido["forma_pagamento"]) ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="painel-conta">
        <h2>Espaço gourmet</h2>
        <?php if (!$gourmet): ?>
            <p class="vazio">Você ainda não reservou o espaço gourmet.</p>
        <?php endif; ?>
        <div class="lista-conta">
            <?php foreach ($gourmet as $reserva): ?>
                <article class="item-conta">
                    <strong><?= h(data_curta($reserva["data_reserva"])) ?> às <?= h(hora_curta($reserva["horario"])) ?></strong>
                    <span class="status"><?= h($reserva["status"]) ?></span>
                    <p><?= h($reserva["comidas"]) ?></p>
                    <p>R$ <?= moeda($reserva["valor"]) ?> · <?= h($reserva["forma_pagamento"]) ?></p>
                    <div class="acoes-conta">
                        <form method="POST" onsubmit="return confirm('Excluir esta reserva?');">
                            <input type="hidden" name="acao" value="excluir_gourmet">
                            <input type="hidden" name="id" value="<?= (int)$reserva["id"] ?>">
                            <button class="btn-perigo" type="submit">Excluir</button>
                        </form>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="painel-conta">
        <h2>Planos</h2>
        <?php if (!$assinaturas): ?>
            <p class="vazio">Você ainda não assinou um plano. <a href="planos.php">Ver planos</a></p>
        <?php endif; ?>
        <div class="lista-conta">
            <?php foreach ($assinaturas as $assinatura): ?>
                <article class="item-conta">
                    <strong><?= h($assinatura["plano"]) ?></strong>
                    <span class="status"><?= h($assinatura["status"]) ?></span>
                    <p>R$ <?= moeda($assinatura["valor"]) ?> · <?= h($assinatura["forma_pagamento"]) ?></p>
                    <?php if ($assinatura["status"] === "Ativa"): ?>
                        <div class="acoes-conta">
                            <form method="POST">
                                <input type="hidden" name="acao" value="cancelar_assinatura">
                                <input type="hidden" name="id" value="<?= (int)$assinatura["id"] ?>">
                                <button class="btn-secundario" type="submit">Cancelar plano</button>
                            </form>
                        </div>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="painel-conta">
        <h2>Excluir conta</h2>
        <p>Esta ação apaga a conta e os registros ligados a ela.</p>
        <form method="POST" onsubmit="return confirm('Excluir sua conta de forma definitiva?');">
            <input type="hidden" name="acao" value="excluir_conta">
            <label for="senha_conta">Confirme sua senha</label>
            <input type="password" id="senha_conta" name="senha" required>
            <button class="btn-perigo" type="submit">Excluir minha conta</button>
        </form>
    </section>
</main>

</body>
</html>
