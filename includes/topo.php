<?php
$menuTopo = [
    "academia" => "Academia",
    "aulas" => "Aulas",
    "eventos" => "Eventos",
    "loja" => "Loja",
    "gourmet" => "Espaço Gourmet"
];

$pagina = $pagina ?? "";
?>

<header class="topo">
    <a href="index.php" class="logo-marca">
        <img src="img/logo.png" alt="SportPlex">
    </a>

    <nav>
        <?php foreach ($menuTopo as $link => $nome): ?>
            <a href="index.php?pagina=<?= h($link) ?>"
               class="<?= $pagina === $link ? "ativo" : "" ?>">
                <?= h($nome) ?>
            </a>
        <?php endforeach; ?>
    </nav>
</header>

<div class="botoes-acesso">
    <?php if (usuario_logado()): ?>
        <span class="usuario-logado">Olá, <?= h($_SESSION["nome"] ?? "") ?></span>
        <a href="minha_conta.php" class="btn-verde">Minha conta</a>
        <a href="logout.php" class="btn-verde">Sair</a>
    <?php else: ?>
        <a href="cadastro.php" class="btn-verde">Criar conta</a>
        <a href="login.php" class="btn-verde">Entrar</a>
    <?php endif; ?>
</div>
