<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

date_default_timezone_set("America/Sao_Paulo");

$host = "localhost";
$banco = "sportplex";
$usuario = "root";
$senha = "root";

$conexao = mysqli_connect($host, $usuario, $senha, $banco);

if (!$conexao) {
    die("Não foi possível conectar ao MySQL. Importe o arquivo database.sql e confira se o servidor está ligado.");
}

mysqli_set_charset($conexao, "utf8mb4");

function h($valor) {
    return htmlspecialchars((string)$valor, ENT_QUOTES, "UTF-8");
}

function contar_caracteres_utf8($texto) {
    $caracteres = [];
    $quantidade = preg_match_all('/./us', (string)$texto, $caracteres);

    return $quantidade === false ? false : $quantidade;
}

function moeda($valor) {
    return number_format((float)$valor, 2, ",", ".");
}

function hora_curta($hora) {
    return substr((string)$hora, 0, 5);
}

function data_curta($data) {
    $dt = DateTime::createFromFormat("Y-m-d", substr((string)$data, 0, 10));
    return $dt ? $dt->format("d/m/Y") : (string)$data;
}

function data_extenso($data) {
    $meses = [
        1 => "janeiro",
        2 => "fevereiro",
        3 => "março",
        4 => "abril",
        5 => "maio",
        6 => "junho",
        7 => "julho",
        8 => "agosto",
        9 => "setembro",
        10 => "outubro",
        11 => "novembro",
        12 => "dezembro"
    ];

    $dt = DateTime::createFromFormat("Y-m-d", substr((string)$data, 0, 10));

    if (!$dt) {
        return (string)$data;
    }

    return $dt->format("d") . " de " . $meses[(int)$dt->format("n")];
}

function url_interna($url) {
    $url = (string)$url;

    if (preg_match('/^[a-z0-9_\-]+\.php(\?[a-z0-9_\-=&%\.]*)?$/i', $url)) {
        return $url;
    }

    return "index.php";
}

function usuario_logado() {
    return !empty($_SESSION["usuario_id"]);
}

function exigir_login() {
    if (usuario_logado()) {
        return;
    }

    $arquivo = basename($_SERVER["SCRIPT_NAME"] ?? "index.php");
    $consulta = $_SERVER["QUERY_STRING"] ?? "";
    $voltar = $arquivo . ($consulta !== "" ? "?" . $consulta : "");

    header("Location: login.php?voltar=" . urlencode(url_interna($voltar)));
    exit;
}

function flash($tipo, $texto) {
    $_SESSION["flash"][$tipo] = $texto;
}

function flash_pegar($tipo) {
    $texto = $_SESSION["flash"][$tipo] ?? "";
    unset($_SESSION["flash"][$tipo]);
    return $texto;
}

function preparar($conexao, $sql, $tipos = "", $params = []) {
    $stmt = mysqli_prepare($conexao, $sql);

    if (!$stmt) {
        die("Erro ao preparar a consulta. Importe novamente o arquivo database.sql.");
    }

    if ($tipos !== "") {
        $refs = [];

        foreach ($params as $indice => $valor) {
            $refs[$indice] = &$params[$indice];
        }

        mysqli_stmt_bind_param($stmt, $tipos, ...$refs);
    }

    if (!mysqli_stmt_execute($stmt)) {
        die("Erro ao executar a operação no banco de dados.");
    }

    return $stmt;
}

function buscar_todos($conexao, $sql, $tipos = "", ...$params) {
    $stmt = preparar($conexao, $sql, $tipos, $params);
    $resultado = mysqli_stmt_get_result($stmt);
    $linhas = [];

    if ($resultado) {
        while ($linha = mysqli_fetch_assoc($resultado)) {
            $linhas[] = $linha;
        }
    }

    mysqli_stmt_close($stmt);
    return $linhas;
}

function buscar_um($conexao, $sql, $tipos = "", ...$params) {
    $linhas = buscar_todos($conexao, $sql, $tipos, ...$params);
    return $linhas[0] ?? null;
}

function executar($conexao, $sql, $tipos = "", ...$params) {
    $stmt = preparar($conexao, $sql, $tipos, $params);
    $id = mysqli_insert_id($conexao);
    mysqli_stmt_close($stmt);
    return $id;
}

function registrar_pagamento($conexao, $usuarioId, $origem, $referenciaId, $valor, $forma) {
    executar(
        $conexao,
        "INSERT INTO pagamentos (usuario_id, origem, referencia_id, valor, forma)
         VALUES (?, ?, ?, ?, ?)",
        "isids",
        $usuarioId,
        $origem,
        $referenciaId,
        $valor,
        $forma
    );
}

function formas_pagamento() {
    return ["PIX", "Cartão de crédito", "Cartão de débito"];
}
