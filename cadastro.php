<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recebe o cadastro da tarefa</title>
</head>
<body>
    <form action="salvaCadastro.php">
        <label for="">Nome da tarefa:</label>
        <!-- $_GET['nome'] -->
        <input type="text" name="nomeTarefa"><br>
        <label for="">Data:</label>
        <input type="date" name="data"><br>
        <input type="submit">
    </form>
</body>
</html>