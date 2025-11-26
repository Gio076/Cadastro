<?php
session_start();
if(!isset($_SESSION['logado']) || $_SESSION)

$novo = [
        "username" => $username,
        "password" => $password
    ];

    $itens[] = $novo;
    saveJson($username, $password);
?>