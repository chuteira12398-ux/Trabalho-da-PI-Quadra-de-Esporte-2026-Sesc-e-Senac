<?php
$voltarLink = $voltarLink ?? "index.php";
$voltarTexto = $voltarTexto ?? "Voltar ao início";
?>

<header class="barra-simples">
    <a href="index.php" class="logo-marca">
        <img src="img/logo.png" alt="SportPlex">
    </a>
    <a class="voltar-barra" href="<?= h($voltarLink) ?>"><?= h($voltarTexto) ?></a>
</header>
