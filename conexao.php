
<?php
session_start();

$host = "localhost";
$banco = "sportplex";
$usuario = "root";
$senha = "root";

$conexao = mysqli_connect(
    $host,
    $usuario,
    $senha,
    $banco
);

if (!$conexao) {
    die("Erro na conexão com o banco de dados.");
}

mysqli_set_charset($conexao, "utf8mb4");
?>
