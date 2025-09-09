<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Salva a tarefa</title>
</head>
<body>
<?php
    $nomeTarefa = $_GET['nomeTarefa'];
    $dataTarefa = $_GET['data'];

    $novaTarefa[$nomeTarefa] = $dataTarefa;

    session_start();
/*
    $tamanho = count($_SESSION['vetor']);

    $_SESSION['vetor'][$tamanho] = $vetor;
    */
    array_push($_SESSION['vetor'], $novaTarefa);

    echo "Tarefa: $nomeTarefa referente a data $dataTarefa foi salva!";
?>
</body>
</html>