
<?php
// Caminho do Controller
$controllerUrl = 'SalasController.php';
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Salas</title>
</head>

<body>

    <h1>Gerenciar Salas</h1>

    <!-- Voltar ao menu principal -->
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
        <?= $salaEdicao ? 'Editar Sala' : 'Cadastrar Sala' ?>
    </h2>

    <form action="<?= $controllerUrl ?>" method="POST">

        <?php if ($salaEdicao): ?>
            <input
                type="hidden"
                name="id_sala"
                value="<?= htmlspecialchars($salaEdicao['id_sala']) ?>"
            >
        <?php endif; ?>

        <input
            type="hidden"
            name="acao"
            value="<?= $salaEdicao ? 'atualizar' : 'criar' ?>"
        >

        <!-- Nome -->
        <div>
            <label for="nome">Nome da sala:</label>

            <input
                type="text"
                id="nome"
                name="nome"
                value="<?= htmlspecialchars($salaEdicao['nome'] ?? '') ?>"
                required
            >
        </div>

        <br>

        <!-- Capacidade -->
        <div>
            <label for="capacidade">Capacidade de pessoas:</label>

            <input
                type="number"
                id="capacidade"
                name="capacidade"
                min="1"
                value="<?= htmlspecialchars($salaEdicao['capacidade'] ?? '') ?>"
                required
            >
        </div>

        <br>

        <!-- Prédio -->
        <div>
            <label for="predio">Prédio:</label>

            <input
                type="text"
                id="predio"
                name="predio"
                value="<?= htmlspecialchars($salaEdicao['predio'] ?? '') ?>"
            >
        </div>

        <br>

        <!-- Andar -->
        <div>
            <label for="andar">Andar:</label>

            <input
                type="text"
                id="andar"
                name="andar"
                value="<?= htmlspecialchars($salaEdicao['andar'] ?? '') ?>"
            >
        </div>

        <br>

        <!-- Tipo de sala -->
        <div>
            <label for="id_tipo">Tipo de sala:</label>

            <select id="id_tipo" name="id_tipo" required>

                <option value="">Selecione um tipo</option>

                <?php foreach ($tiposSala as $tipo): ?>

                    <option
                        value="<?= htmlspecialchars($tipo['id_tipo']) ?>"
                        <?= (
                            isset($salaEdicao['id_tipo']) &&
                            $salaEdicao['id_tipo'] == $tipo['id_tipo']
                        ) ? 'selected' : '' ?>
                    >
                        <?= htmlspecialchars($tipo['nome']) ?>
                    </option>

                <?php endforeach; ?>

            </select>
        </div>

        <br>


        <!-- Status: aparece somente na edição -->
        <?php if ($salaEdicao): ?>

            <div>
                <label for="ativa">Status:</label>

                <select id="ativa" name="ativa" required>

                    <option
                        value="1"
                        <?= $salaEdicao['ativa'] ? 'selected' : '' ?>
                    >
                        Ativa
                    </option>

                    <option
                        value="0"
                        <?= !$salaEdicao['ativa'] ? 'selected' : '' ?>
                    >
                        Inativa
                    </option>

                </select>
            </div>

            <br>

        <?php endif; ?>

        <button type="submit">
            <?= $salaEdicao ? 'Salvar Alterações' : 'Cadastrar Sala' ?>
        </button>

        <?php if ($salaEdicao): ?>
            <a href="<?= $controllerUrl ?>">Cancelar edição</a>
        <?php endif; ?>

    </form>


    <hr>


    <!-- LISTAGEM DAS SALAS -->
    <h2>Salas Cadastradas</h2>

    <?php if (count($salas) > 0): ?>

        <table border="1" cellpadding="10">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Capacidade</th>
                    <th>Prédio</th>
                    <th>Andar</th>
                    <th>Tipo</th>
                    <th>Status</th>
                    <th>Ações</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($salas as $itemSala): ?>

                    <tr>

                        <td>
                            <?= htmlspecialchars($itemSala['id_sala']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($itemSala['nome']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($itemSala['capacidade']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($itemSala['predio'] ?? '') ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($itemSala['andar'] ?? '') ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($itemSala['nome_tipo']) ?>
                        </td>

                        <td>
                            <?= $itemSala['ativa'] ? 'Ativa' : 'Inativa' ?>
                        </td>

                        <td>

                            <!-- Editar -->
                            <a href="<?= $controllerUrl ?>?editar=<?= $itemSala['id_sala'] ?>">
                                Editar
                            </a>

                            <!-- Excluir -->
                            <form
                                action="<?= $controllerUrl ?>"
                                method="POST"
                                style="display: inline;"
                                onsubmit="return confirm('Tem certeza que deseja excluir esta sala?');"
                            >

                                <input
                                    type="hidden"
                                    name="acao"
                                    value="excluir"
                                >

                                <input
                                    type="hidden"
                                    name="id_sala"
                                    value="<?= htmlspecialchars($itemSala['id_sala']) ?>"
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

        <p>Nenhuma sala cadastrada.</p>

    <?php endif; ?>

</body>
</html>
