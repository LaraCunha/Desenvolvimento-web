
<?php
// Define o caminho do Controller para os formulários
$controllerUrl = 'TipoSalaController.php';
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tipos de Sala</title>
</head>
<body>

    <h1>Gerenciar Tipos de Sala</h1>

    <a href="../index.php">
    <button type="button">Voltar ao menu principal</button>
    </a>

    <!-- Mensagem de retorno -->
    <?php if (!empty($mensagem)): ?>
        <p>
            <?= htmlspecialchars($mensagem) ?>
        </p>
    <?php endif; ?>


    <!-- FORMULÁRIO DE CADASTRO OU EDIÇÃO -->
    <h2>
        <?= $tipoEdicao ? 'Editar Tipo de Sala' : 'Cadastrar Tipo de Sala' ?>
    </h2>

    <form action="<?= $controllerUrl ?>" method="POST">

        <?php if ($tipoEdicao): ?>
            <input
                type="hidden"
                name="id_tipo"
                value="<?= htmlspecialchars($tipoEdicao['id_tipo']) ?>"
            >
        <?php endif; ?>

        <input
            type="hidden"
            name="acao"
            value="<?= $tipoEdicao ? 'atualizar' : 'criar' ?>"
        >

        <div>
            <label for="nome">Nome:</label>
            <input
                type="text"
                id="nome"
                name="nome"
                value="<?= htmlspecialchars($tipoEdicao['nome'] ?? '') ?>"
                required
            >
        </div>

        <br>

        <div>
            <label for="descricao">Descrição:</label>
            <textarea
                id="descricao"
                name="descricao"
            ><?= htmlspecialchars($tipoEdicao['descricao'] ?? '') ?></textarea>
        </div>

        <br>

        <button type="submit">
            <?= $tipoEdicao ? 'Salvar Alterações' : 'Cadastrar' ?>
        </button>

        <?php if ($tipoEdicao): ?>
            <a href="<?= $controllerUrl ?>">Cancelar edição</a>
        <?php endif; ?>

    </form>


    <hr>


    <!-- LISTAGEM DOS TIPOS DE SALA -->
    <h2>Tipos de Sala Cadastrados</h2>

    <?php if (count($tipos) > 0): ?>

        <table border="1" cellpadding="10">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Descrição</th>
                    <th>Ações</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($tipos as $tipo): ?>

                    <tr>
                        <td>
                            <?= htmlspecialchars($tipo['id_tipo']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($tipo['nome']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($tipo['descricao'] ?? '') ?>
                        </td>

                        <td>

                            <!-- Botão de editar -->
                            <a href="<?= $controllerUrl ?>?editar=<?= $tipo['id_tipo'] ?>">
                                Editar
                            </a>

                            <!-- Formulário de excluir -->
                            <form
                                action="<?= $controllerUrl ?>"
                                method="POST"
                                style="display: inline;"
                                onsubmit="return confirm('Tem certeza que deseja excluir este tipo de sala?');"
                            >
                                <input
                                    type="hidden"
                                    name="acao"
                                    value="excluir"
                                >

                                <input
                                    type="hidden"
                                    name="id_tipo"
                                    value="<?= htmlspecialchars($tipo['id_tipo']) ?>"
                                >

                                <button type="submit">
                                    Excluir
                                </button>
                            </form>

                        </td>
                    </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

    <?php else: ?>

        <p>Nenhum tipo de sala cadastrado.</p>

    <?php endif; ?>

</body>
</html>
