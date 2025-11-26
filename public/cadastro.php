<?php
session_start();
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $username = htmlspecialchars(trim($_POST['usuario']));
    $password = htmlspecialchars(trim($_POST['senha']));

    header("Location: formCadastro.php");

    
}?>