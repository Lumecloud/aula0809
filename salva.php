<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Salva o dado</title>
</head>
<body>
<?php
    $nome = $_GET['nome'];
    $idade = $_GET['idade'];

    $novo[$nome] = $idade;

    session_start();
/*
    $tamanho = count($_SESSION['vetor']);

    $_SESSION['vetor'][$tamanho] = $vetor;
    */
    array_push($_SESSION['vetor'], $novo);

    echo "$nome e $idade salvos!";
?>
</body>
</html>