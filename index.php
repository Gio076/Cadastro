<?php
session_start();

if(!$_SESSION["logado"]) {
    header("Location: public/formCadastro.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Início</title>
    <link rel="stylesheet" href="css/style.css2">
</head>
<body>
    <h2>Bem vindo, Admin!</h2>
    <a href="formCadastro.php">Cadastrar Usuário</a><br>
    <a href="usuario.php">Armazenar</a><br>
    <a href="cadastro.php">Processar</a> 

</body>
</html>