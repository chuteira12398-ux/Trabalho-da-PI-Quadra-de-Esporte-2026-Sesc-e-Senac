<?php

$consulta = $_SERVER["QUERY_STRING"] ?? "";
$destino = "index.php" . ($consulta !== "" ? "?" . $consulta : "");

header("Location: " . $destino);
exit;
