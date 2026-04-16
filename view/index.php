<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Painel Copa do Mundo</title>
    <link rel="stylesheet" href="view/style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Copa do Mundo</h1>
            <button id="trocar-tema">Mudar Tema</button>
        </div>

        <div class="card-form">
            <h2><?= $editando ? 'Editar Seleção' : 'Cadastrar Seleção' ?></h2>
            <form action="index.php?action=<?= $editando ? 'update' : 'create' ?>" method="POST">
                <?php if ($editando): ?>
                    <input type="hidden" name="id" value="<?= $editando['id_selecoes'] ?>">
                <?php endif; ?>

                <div class="row">
                    <input type="text" name="nome" placeholder="Nome" value="<?= $editando['nome'] ?? '' ?>" required>
                    <input type="text" name="grupo" placeholder="Grupo" value="<?= $editando['grupo'] ?? '' ?>" required>
                </div>
                <div class="row">
                    <input type="number" name="titulo" placeholder="Títulos" value="<?= $editando['titulo'] ?? '' ?>" required>
                    <input type="number" name="participacoes" placeholder="Participações" value="<?= $editando['participacoes'] ?? '' ?>" required>
                </div>
                
                <button type="submit" class="btn-main"><?= $editando ? 'Salvar Mudanças' : 'Cadastrar' ?></button>
                <?php if ($editando): ?> <a href="index.php" class="btn-link">Cancelar</a> <?php endif; ?>
            </form>
        </div>

        <table class="tabela">
            <thead>
                <tr>
                    <th>Seleção</th>
                    <th>Grupo</th>
                    <th>Títulos</th>
                    <th>Participações</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($selecoes as $s): ?>
                <tr>
                    <td><strong><?= htmlspecialchars($s['nome']) ?></strong></td>
                    <td><?= htmlspecialchars($s['grupo']) ?></td>
                    <td><?= $s['titulo'] ?> </td>
                    <td><?= $s['participacoes'] ?> </td>
                    <td>
                        <a href="index.php?action=editar&id=<?= $s['id_selecoes'] ?>" class="edit">Editar</a>
                        <a href="index.php?action=excluir&id=<?= $s['id_selecoes'] ?>" class="del" onclick="return confirm('Apagar?')">Excluir</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <footer class="footer">
            <p>&copy; 2026 World Cup feito por João Vitor Gomes - Gestão de Dados Esportivos</p>
        </footer>
    </div>

    <script>
        const btn = document.getElementById('trocar-tema');
        btn.onclick = () => {
            document.body.classList.toggle('dark-mode');
            localStorage.setItem('theme', document.body.classList.contains('dark-mode') ? 'dark' : 'light');
        };
        if(localStorage.getItem('theme') === 'dark') document.body.classList.add('dark-mode');
    </script>
</body>
</html>