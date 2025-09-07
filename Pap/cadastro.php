<?php
require_once "conexao.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = trim($_POST["nome"]);
    $email = trim($_POST["email"]);
    $senha = password_hash($_POST["senha"], PASSWORD_DEFAULT);

    try {
        $sql = "INSERT INTO usuarios (nome, email, senha) VALUES (:nome, :email, :senha)";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(":nome", $nome);
        $stmt->bindParam(":email", $email);
        $stmt->bindParam(":senha", $senha);
        $stmt->execute();

        header("Location: login.php?sucesso=1");
        exit;
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) {
            header("Location: cadastro.html?erro=email");
            exit;
        } else {
            die("Erro: " . $e->getMessage());
        }
    }
}
?>
