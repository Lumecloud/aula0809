<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mostra dado</title>
</head>
<body>
<?php
    session_start();

    print_r($_SESSION["vetor"]);/*

    if( isset($_SESSION['vetor']) ) {
        echo "Tamanho: " . count($_SESSION['vetor']);
    } else {
        echo "Tamanho: 0";
    }
        */
?>
</body>
</html>