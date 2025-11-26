<?php
session_start();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <a href="index.php">Início</a>

    <h1>Cadastro</h1>


    <div class="form">
    <form action="cadastro.php" method="post">
        <input type="text" name="usuario" placeholder="Usuário">
        <input type="text" name="senha" placeholder="Senha">
        <input type="submit" value="entrar">    

    </form>    
    </div>
</body>
</html>