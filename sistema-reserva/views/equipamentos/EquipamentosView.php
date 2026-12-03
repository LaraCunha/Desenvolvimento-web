
<?php

// Endereço do Controller
$controllerUrl = 'EquipamentosController.php';

// Protege os textos exibidos na página
function escapar($valor)
{
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
}

$editando = $equipamentoEdicao !== null;

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Gerenciar Equipamentos</title>

    <link rel="stylesheet" href="../css/style.css">

    <style>
        .secao-equipamentos {
            margin: 30px 0;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 8px;
        }

        .campo {
            margin-bottom: 15px;
        }

        .campo label {
            display: block;
            margin-bottom: 6px;
        }

        .campo input,
        .campo select {
            width: 100%;
            max-width: 450px;
            padding: 9px;
            box-sizing: border-box;
        }

        .tabela-equipamentos {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        .tabela-equipamentos th,
        .tabela-equipamentos td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }

        .tabela-equipamentos th {
            background-color: #f2f2f2;
        }

        .mensagem {
            padding: 12px;
            margin: 15px 0;
            background-color: #e8f5e9;
            border-radius: 5px;
        }

        .acoes {
            display: flex;
            gap: 8px;
            align-items: center;
            flex-wrap: wrap;
        }

        .acoes form {
            margin: 0;
        }

        .informacao-sala {
            color: #555;
            font-size: 0.9em;
        }

        .botao-cancelar {
            margin-left: 8px;
        }
    </style>

</head>

<body>

    <h1>Gerenciar equipamentos</h1>

    <?php if ($mensagem !== ''): ?>
        <div class="mensagem">
            <?= escapar($mensagem) ?>
        </div>
    <?php endif; ?>


    <!-- ====================================== -->
    <!-- 1. CADASTRAR OU EDITAR EQUIPAMENTO -->
    <!-- ====================================== -->

    <section class="secao-equipamentos">

        <h2>
            <?= $editando ? 'Editar equipamento' : 'Cadastrar equipamento' ?>
        </h2>

        <form action="<?= escapar($controllerUrl) ?>" method="POST">

            <input
                type="hidden"
                name="acao"
                value="<?= $editando ? 'atualizar' : 'criar' ?>"
            >

            <?php if ($editando): ?>
                <input
                    type="hidden"
                    name="id_equipamento"
                    value="<?= escapar($equipamentoEdicao['id_equipamento']) ?>"
                >
            <?php endif; ?>

            <div class="campo">

                <label for="nome">Nome do equipamento:</label>

                <input
                    type="text"
                    id="nome"
                    name="nome"
                    value="<?= $editando ? escapar($equipamentoEdicao['nome']) : '' ?>"
                    placeholder="Ex.: Projetor multimídia"
                    required
                >

            </div>

            <button type="submit">
                <?= $editando ? 'Salvar alterações' : 'Cadastrar equipamento' ?>
            </button>

            <?php if ($editando): ?>

                <a
                    href="<?= escapar($controllerUrl) ?>"
                    class="botao-cancelar"
                >
                    Cancelar edição
                </a>

            <?php endif; ?>

        </form>

    </section>


    <!-- ====================================== -->
    <!-- 2. LISTAR EQUIPAMENTOS -->
    <!-- ====================================== -->

    <section class="secao-equipamentos">

        <h2>Equipamentos cadastrados</h2>

        <?php if (count($equipamentos) > 0): ?>

            <table class="tabela-equipamentos">

                <thead>
                    <tr>
                        <th>Equipamento</th>
                        <th>Ações</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($equipamentos as $item): ?>

                        <tr>

                            <td>
                                <?= escapar($item['nome']) ?>
                            </td>

                            <td>

                                <div class="acoes">

                                    <!-- Editar equipamento -->
                                    <a href="<?= escapar($controllerUrl) ?>?editar=<?= escapar($item['id_equipamento']) ?>">
                                        <button type="button">Editar</button>
                                    </a>

                                    <!-- Excluir equipamento -->
                                    <form
                                        action="<?= escapar($controllerUrl) ?>"
                                        method="POST"
                                        onsubmit="return confirm('Deseja realmente excluir este equipamento e suas associações?');"
                                    >

                                        <input
                                            type="hidden"
                                            name="acao"
                                            value="excluir"
                                        >

                                        <input
                                            type="hidden"
                                            name="id_equipamento"
                                            value="<?= escapar($item['id_equipamento']) ?>"
                                        >

                                        <button type="submit">Excluir</button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        <?php else: ?>

            <p>Nenhum equipamento cadastrado.</p>

        <?php endif; ?>

    </section>


    <!-- ====================================== -->
    <!-- 3. RELACIONAR EQUIPAMENTO A UMA SALA -->
    <!-- ====================================== -->

    <section class="secao-equipamentos">

        <h2>Relacionar equipamento a uma sala</h2>

        <p>
            Selecione um equipamento já cadastrado, escolha a sala
            e informe quantas unidades estão disponíveis nela.
        </p>

        <?php if (count($equipamentos) > 0 && count($salas) > 0): ?>

            <form action="<?= escapar($controllerUrl) ?>" method="POST">

                <input
                    type="hidden"
                    name="acao"
                    value="relacionar"
                >

                <div class="campo">

                    <label for="id_equipamento">Equipamento:</label>

                    <select
                        name="id_equipamento"
                        id="id_equipamento"
                        required
                    >

                        <option value="">Selecione um equipamento</option>

                        <?php foreach ($equipamentos as $item): ?>

                            <option value="<?= escapar($item['id_equipamento']) ?>">
                                <?= escapar($item['nome']) ?>
                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>


                <div class="campo">

                    <label for="id_sala">Sala:</label>

                    <select
                        name="id_sala"
                        id="id_sala"
                        required
                    >

                        <option value="">Selecione uma sala</option>

                        <?php foreach ($salas as $sala): ?>

                            <option value="<?= escapar($sala['id_sala']) ?>">

                                <?= escapar($sala['nome']) ?>
                                -
                                Prédio: <?= escapar($sala['predio'] ?: 'Não informado') ?>
                                -
                                Andar: <?= escapar($sala['andar'] ?: 'Não informado') ?>

                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>


                <div class="campo">

                    <label for="quantidade">Quantidade:</label>

                    <input
                        type="number"
                        id="quantidade"
                        name="quantidade"
                        min="1"
                        value="1"
                        required
                    >

                </div>

                <button type="submit">
                    Relacionar à sala
                </button>

            </form>

        <?php elseif (count($equipamentos) === 0): ?>

            <p>Cadastre um equipamento antes de criar uma associação.</p>

        <?php else: ?>

            <p>Cadastre uma sala antes de criar uma associação.</p>

        <?php endif; ?>

    </section>


    <!-- ====================================== -->
    <!-- 4. LISTAR ASSOCIAÇÕES EXISTENTES -->
    <!-- ====================================== -->

    <section class="secao-equipamentos">

        <h2>Equipamentos relacionados às salas</h2>

        <?php if (count($associacoesEquipamentos) > 0): ?>

            <table class="tabela-equipamentos">

                <thead>
                    <tr>
                        <th>Equipamento</th>
                        <th>Sala</th>
                        <th>Prédio</th>
                        <th>Andar</th>
                        <th>Quantidade</th>
                        <th>Ações</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($associacoesEquipamentos as $associacao): ?>

                        <tr>

                            <td>
                                <?= escapar($associacao['nome_equipamento']) ?>
                            </td>

                            <td>
                                <?= escapar($associacao['nome_sala']) ?>
                            </td>

                            <td>
                                <?= escapar($associacao['predio'] ?: 'Não informado') ?>
                            </td>

                            <td>
                                <?= escapar($associacao['andar'] ?: 'Não informado') ?>
                            </td>

                            <td>

                                <!-- Formulário para alterar a quantidade -->
                                <form
                                    action="<?= escapar($controllerUrl) ?>"
                                    method="POST"
                                    class="acoes"
                                >

                                    <input
                                        type="hidden"
                                        name="acao"
                                        value="atualizar_quantidade"
                                    >

                                    <input
                                        type="hidden"
                                        name="id_equipamento"
                                        value="<?= escapar($associacao['id_equipamento']) ?>"
                                    >

                                    <input
                                        type="hidden"
                                        name="id_sala"
                                        value="<?= escapar($associacao['id_sala']) ?>"
                                    >

                                    <input
                                        type="number"
                                        name="quantidade"
                                        min="1"
                                        value="<?= escapar($associacao['quantidade']) ?>"
                                        required
                                        style="width: 75px;"
                                    >

                                    <button type="submit">
                                        Salvar
                                    </button>

                                </form>

                            </td>

                            <td>

                                <!-- Remover somente a associação -->
                                <form
                                    action="<?= escapar($controllerUrl) ?>"
                                    method="POST"
                                    onsubmit="return confirm('Deseja remover este equipamento da sala?');"
                                >

                                    <input
                                        type="hidden"
                                        name="acao"
                                        value="remover_associacao"
                                    >

                                    <input
                                        type="hidden"
                                        name="id_equipamento"
                                        value="<?= escapar($associacao['id_equipamento']) ?>"
                                    >

                                    <input
                                        type="hidden"
                                        name="id_sala"
                                        value="<?= escapar($associacao['id_sala']) ?>"
                                    >

                                    <button type="submit">
                                        Remover
                                    </button>

                                </form>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        <?php else: ?>

            <p>Nenhum equipamento relacionado a uma sala.</p>

        <?php endif; ?>

    </section>


    <br>

    <!-- Voltar ao menu principal -->
    <a href="../index.php">
        <button type="button">Voltar ao menu principal</button>
    </a>

</body>
</html>
