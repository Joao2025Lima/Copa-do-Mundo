<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Seleção - Copa do Mundo</title>
    <link rel="stylesheet" href="../public/style.css">
</head>
<body>
    <div class="container">
        <h2>Editar Dados da Seleção</h2>

        <form action="index.php?action=atualizar&id=<?php echo $dados['id']; ?>" method="POST">
            <div>
                <label>Nome da Seleção:</label>
                <input type="text" name="nome" value="<?php echo htmlspecialchars($dados['nome']); ?>" required>
            </div>

            <div>
                <label>Grupo:</label>
                <input type="text" name="grupo" value="<?php echo htmlspecialchars($dados['grupo']); ?>" required maxlength="1">
            </div>

            <div>
                <label>Número de Títulos:</label>
                <input type="number" name="titulos" value="<?php echo $dados['titulos']; ?>" min="0">
            </div>

            <button type="submit">Atualizar Seleção</button>
            <a href="index.php" style="margin-top: 10px; display: block; text-align: center;">Cancelar e Voltar</a>
        </form>
    </div>
</body>
</html>