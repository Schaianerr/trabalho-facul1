<?php
session_start();
require "conexao.php";

    //comando trim tira os espaços em branco das variáveis
    $usuario = trim($_POST["usuario"]);
    $senha = trim($_POST["senha"]);

    $sql = "SELECT id, usuario, senha FROM usuarios WHERE usuario = :usuario AND senha = :senha LIMIT 1";
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(":usuario", $usuario);
    $stmt->bindValue(":senha", $senha);
    $stmt->execute();

    if ($stmt->rowCount() > 0) {
        $dados = $stmt->fetch(PDO::FETCH_ASSOC);
        $_SESSION['usuario_id'] = $dados['id'];
        $_SESSION['usuario_nome'] = $dados['usuario'];
        header("Location: painel.php");
        exit;
    } else {
        echo "Usuário ou senha incorretos.";
    }

