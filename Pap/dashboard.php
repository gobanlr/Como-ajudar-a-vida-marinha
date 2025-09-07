<?php
session_start();


if (!isset($_SESSION["usuario"])) {
    header("Location: login.html");
    exit;
}

$nome = htmlspecialchars($_SESSION["usuario"]["nome"]);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
</head>
<body>
    <h1>Bem-vindo, <?= $nome ?>!</h1>
    <p>Você está logado com sucesso.</p>
    <a href="logout.php">Sair</a>
</body>
</html>
