<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="view/style.css">
</head>
<body>
    <div class="container">
        <h2>Cadastrar Seleção</h2>
        <form action="index.php?action=create" method="POST">
            <input type="text" name="nome" placeholder="Nome" required>
            <input type="text" name="grupo" placeholder="Grupo" required>
            <input type="number" name="titulo" placeholder="Títulos" required>
            <button type="submit" class="btn btn-add">Salvar</button>
            <a href="index.php">Voltar</a>
        </form>
    </div>
</body>
</html>