
<?php
// Função para proteger os dados exibidos na página
$e = fn($valor) => htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservas de Salas</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            background-color: #f5f5f5;
        }

        h1, h2 {
            color: #333;
        }

        .secao {
            background: white;
            padding: 20px;
            margin-bottom: 25px;
            border-radius: 8px;
        }

        .campo {
            margin-bottom: 15px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }

        input, select, textarea {
            padding: 9px;
            width: 100%;
            max-width: 400px;
            box-sizing: border-box;
        }

        input[type="checkbox"] {
            width: auto;
        }

        .lista-equipamentos label {
            display: inline-block;
            margin-right: 15px;
            margin-bottom: 8px;
            font-weight: normal;
        }

        button, .botao {
            display: inline-block;
            padding: 10px 16px;
            border: none;
            border-radius: 5px;
            background: #2864a5;
            color: white;
            text-decoration: none;
            cursor: pointer;
        }

        button:hover, .botao:hover {
            background: #194b80;
        }

        .sala-card {
            border: 1px solid #ddd;
            padding: 18px;
            margin-bottom: 15px;
            border-radius: 7px;
        }

        .mensagem {
            padding: 12px;
            margin-bottom: 20px;
            border-radius: 5px;
        }

        .sucesso {
            background: #d9f2df;
            color: #205b2e;
        }

        .erro {
            background: #f8d7da;
            color: #842029;
        }

        .semelhantes {
            background: #fff3cd;
            color: #664d03;
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 15px;
        }

        .sem-resultados {
            color: #666;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }

        th {
            background: #eee;
        }
    </style>
</head>

<body>

    <h1>Reservas de Salas</h1>

    <p>
        <a href="../index.php">Voltar ao menu principal</a>
    </p>

    <!-- MENSAGENS DO CONTROLLER -->

    <?php if ($mensagem !== ''): ?>
        <div class="mensagem <?= $tipoMensagem === 'sucesso' ? 'sucesso' : 'erro' ?>">
            <?= $e($mensagem) ?>
        </div>
    <?php endif; ?>

    <?php if ($erroPesquisa !== ''): ?>
        <div class="mensagem erro">
            <?= $e($erroPesquisa) ?>
        </div>
    <?php endif; ?>


    <!-- =================================================
         1. FORMULÁRIO DE PESQUISA
    ================================================== -->

    <section class="secao">

        <h2>Pesquisar salas disponíveis</h2>

        <form method="GET" action="ReservaController.php">

            <div class="campo">
                <label for="data">Data da reserva *</label>
                <input
                    type="date"
                    id="data"
                    name="data"
                    value="<?= $e($filtros['data']) ?>"
                    required
                >
            </div>

            <div class="campo">
                <label for="hora_inicio">Hora de início *</label>
                <input
                    type="time"
                    id="hora_inicio"
                    name="hora_inicio"
                    value="<?= $e($filtros['hora_inicio']) ?>"
                    required
                >
            </div>

            <div class="campo">
                <label for="hora_fim">Hora de término *</label>
                <input
                    type="time"
                    id="hora_fim"
                    name="hora_fim"
                    value="<?= $e($filtros['hora_fim']) ?>"
                    required
                >
            </div>

            <div class="campo">
                <label for="capacidade">Capacidade mínima</label>
                <input
                    type="number"
                    id="capacidade"
                    name="capacidade"
                    min="1"
                    value="<?= $e($filtros['capacidade']) ?>"
                    placeholder="Ex.: 20"
                >
            </div>

            <div class="campo">
                <label for="id_tipo">Tipo de sala</label>
                <select id="id_tipo" name="id_tipo">
                    <option value="">Todos os tipos</option>

                    <?php foreach ($tiposSala as $tipo): ?>
                        <option
                            value="<?= $e($tipo['id_tipo']) ?>"
                            <?= (string) $filtros['id_tipo'] === (string) $tipo['id_tipo'] ? 'selected' : '' ?>
                        >
                            <?= $e($tipo['nome']) ?>
                        </option>
                    <?php endforeach; ?>

                </select>
            </div>

            <div class="campo">
                <label for="predio">Prédio</label>
                <select id="predio" name="predio">
                    <option value="">Todos os prédios</option>

                    <?php foreach ($predios as $item): ?>
                        <option
                            value="<?= $e($item['predio']) ?>"
                            <?= $filtros['predio'] === $item['predio'] ? 'selected' : '' ?>
                        >
                            <?= $e($item['predio']) ?>
                        </option>
                    <?php endforeach; ?>

                </select>
            </div>

            <div class="campo">
                <label for="andar">Andar</label>
                <select id="andar" name="andar">
                    <option value="">Todos os andares</option>

                    <?php foreach ($andares as $item): ?>
                        <option
                            value="<?= $e($item['andar']) ?>"
                            <?= $filtros['andar'] === $item['andar'] ? 'selected' : '' ?>
                        >
                            <?= $e($item['andar']) ?>
                        </option>
                    <?php endforeach; ?>

                </select>
            </div>

            <div class="campo">
                <label>Equipamentos necessários</label>

                <div class="lista-equipamentos">

                    <?php foreach ($equipamentosDisponiveis as $equipamento): ?>

                        <label>
                            <input
                                type="checkbox"
                                name="equipamentos[]"
                                value="<?= $e($equipamento['id_equipamento']) ?>"
                                <?= in_array(
                                    (string) $equipamento['id_equipamento'],
                                    array_map('strval', $filtros['equipamentos']),
                                    true
                                ) ? 'checked' : '' ?>
                            >

                            <?= $e($equipamento['nome']) ?>
                        </label>

                    <?php endforeach; ?>

                    <?php if (count($equipamentosDisponiveis) === 0): ?>
                        <p>Nenhum equipamento cadastrado.</p>
                    <?php endif; ?>

                </div>
            </div>

            <button type="submit">Pesquisar salas</button>

        </form>

    </section>


    <!-- =================================================
         2. RESULTADOS DA PESQUISA
    ================================================== -->

    <?php if ($resultadoPesquisa !== null && $erroPesquisa === ''): ?>

        <section class="secao">

            <h2>Resultados da pesquisa</h2>

            <?php if ($tipoResultado === 'exatas'): ?>

                <p>
                    Encontramos salas que atendem a todos os requisitos informados.
                </p>

            <?php elseif ($tipoResultado === 'semelhantes'): ?>

                <div class="semelhantes">
                    <strong>Nenhuma sala atende a todos os requisitos.</strong>
                    <p>
                        Por isso, estamos mostrando salas semelhantes disponíveis.
                        Elas possuem pelo menos um dos equipamentos solicitados.
                    </p>
                </div>

            <?php endif; ?>


            <?php if (count($salasEncontradas) > 0): ?>

                <?php foreach ($salasEncontradas as $sala): ?>

                    <article class="sala-card">

                        <h3><?= $e($sala['nome']) ?></h3>

                        <p>
                            <strong>Tipo:</strong>
                            <?= $e($sala['tipo_sala']) ?>
                        </p>

                        <p>
                            <strong>Capacidade:</strong>
                            <?= $e($sala['capacidade']) ?> pessoas
                        </p>

                        <p>
                            <strong>Prédio:</strong>
                            <?= $e($sala['predio'] ?: 'Não informado') ?>
                        </p>

                        <p>
                            <strong>Andar:</strong>
                            <?= $e($sala['andar'] ?: 'Não informado') ?>
                        </p>

                        <?php if ($tipoResultado === 'semelhantes'): ?>

                            <p>
                                <strong>Equipamentos solicitados encontrados:</strong>
                                <?= $e($sala['equipamentos_compativeis']) ?>
                                de
                                <?= count($filtros['equipamentos']) ?>
                            </p>

                        <?php endif; ?>

                        <details>
                            <summary>Ver equipamentos da sala</summary>

                            <?php if (count($sala['equipamentos']) > 0): ?>

                                <ul>
                                    <?php foreach ($sala['equipamentos'] as $equipamento): ?>
                                        <li>
                                            <?= $e($equipamento['nome']) ?>
                                            — Quantidade: <?= $e($equipamento['quantidade']) ?>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>

                            <?php else: ?>

                                <p>Esta sala não possui equipamentos cadastrados.</p>

                            <?php endif; ?>

                        </details>

                        <br>

                        <a
                            class="botao"
                            href="<?= $e($sala['url_selecionar']) ?>"
                        >
                            Selecionar esta sala
                        </a>

                    </article>

                <?php endforeach; ?>

            <?php else: ?>

                <p class="sem-resultados">
                    Nenhuma sala disponível foi encontrada para os filtros informados.
                </p>

            <?php endif; ?>

        </section>

    <?php endif; ?>


    <!-- =================================================
         3. CONFIRMAR RESERVA
    ================================================== -->

    <?php if ($salaSelecionada !== null): ?>

        <section class="secao">

            <h2>Confirmar reserva</h2>

            <p>
                Você selecionou a sala:
                <strong><?= $e($salaSelecionada['nome']) ?></strong>
            </p>

            <p>
                <strong>Data:</strong>
                <?= $e($filtros['data']) ?>
            </p>

            <p>
                <strong>Horário:</strong>
                <?= $e($filtros['hora_inicio']) ?>
                até
                <?= $e($filtros['hora_fim']) ?>
            </p>

            <form method="POST" action="ReservaController.php">

                <input type="hidden" name="acao" value="criar">

                <input
                    type="hidden"
                    name="id_sala"
                    value="<?= $e($salaSelecionada['id_sala']) ?>"
                >

                <input
                    type="hidden"
                    name="data_reserva"
                    value="<?= $e($filtros['data']) ?>"
                >

                <input
                    type="hidden"
                    name="hora_inicio"
                    value="<?= $e($filtros['hora_inicio']) ?>"
                >

                <input
                    type="hidden"
                    name="hora_fim"
                    value="<?= $e($filtros['hora_fim']) ?>"
                >

                <div class="campo">
                    <label for="finalidade">Finalidade da reserva *</label>

                    <textarea
                        id="finalidade"
                        name="finalidade"
                        maxlength="255"
                        rows="3"
                        required
                    ></textarea>
                </div>

                <button type="submit">
                    Confirmar reserva
                </button>

            </form>

        </section>

    <?php endif; ?>


<!-- =================================================
     EDIÇÃO DE RESERVA
================================================== -->

<?php if ($reservaEdicao !== null): ?>

    <section class="secao">

        <h2>Editar reserva</h2>

        <form method="POST" action="ReservaController.php">

            <input type="hidden" name="acao" value="atualizar">

            <input
                type="hidden"
                name="id_reserva"
                value="<?= $e($reservaEdicao['id_reserva']) ?>"
            >

            <div class="campo">
                <label for="id_sala_edicao">Sala *</label>

                <select
                    id="id_sala_edicao"
                    name="id_sala"
                    required
                >

                    <?php foreach ($salasAtivas as $sala): ?>

                        <option
                            value="<?= $e($sala['id_sala']) ?>"
                            <?= (int) $reservaEdicao['id_sala'] === (int) $sala['id_sala'] ? 'selected' : '' ?>
                        >
                            <?= $e($sala['nome']) ?>
                            - <?= $e($sala['tipo_sala']) ?>
                            (<?= $e($sala['predio'] ?: 'Prédio não informado') ?>)
                        </option>

                    <?php endforeach; ?>

                </select>
            </div>

            <div class="campo">
                <label for="data_edicao">Data *</label>

                <input
                    type="date"
                    id="data_edicao"
                    name="data_reserva"
                    value="<?= $e($reservaEdicao['data_reserva']) ?>"
                    required
                >
            </div>

            <div class="campo">
                <label for="inicio_edicao">Hora de início *</label>

                <input
                    type="time"
                    id="inicio_edicao"
                    name="hora_inicio"
                    value="<?= $e(substr($reservaEdicao['hora_inicio'], 0, 5)) ?>"
                    required
                >
            </div>

            <div class="campo">
                <label for="fim_edicao">Hora de término *</label>

                <input
                    type="time"
                    id="fim_edicao"
                    name="hora_fim"
                    value="<?= $e(substr($reservaEdicao['hora_fim'], 0, 5)) ?>"
                    required
                >
            </div>

            <div class="campo">
                <label for="finalidade_edicao">Finalidade *</label>

                <textarea
                    id="finalidade_edicao"
                    name="finalidade"
                    maxlength="255"
                    rows="3"
                    required
                ><?= $e($reservaEdicao['finalidade']) ?></textarea>
            </div>

            <button type="submit">
                Salvar alterações
            </button>

            <a
                class="botao"
                href="ReservaController.php"
            >
                Voltar
            </a>

        </form>

    </section>

<?php endif; ?>


    <!-- =================================================
         4. LISTAGEM DE RESERVAS
    ================================================== -->

    <section class="secao">

        <h2>Reservas cadastradas</h2>

        <?php if (count($reservas) > 0): ?>

            <table>

                <thead>
                    <tr>
                        <th>Sala</th>
                        <th>Tipo</th>
                        <th>Prédio</th>
                        <th>Andar</th>
                        <th>Data</th>
                        <th>Início</th>
                        <th>Término</th>
                        <th>Finalidade</th>
                        <th>Status</th>
                        <th>Ações</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($reservas as $reserva): ?>

                        <tr>
                            <td><?= $e($reserva['sala']) ?></td>
                            <td><?= $e($reserva['tipo_sala']) ?></td>
                            <td><?= $e($reserva['predio'] ?: 'Não informado') ?></td>
                            <td><?= $e($reserva['andar'] ?: 'Não informado') ?></td>
                            <td><?= $e($reserva['data_reserva']) ?></td>
                            <td><?= $e($reserva['hora_inicio']) ?></td>
                            <td><?= $e($reserva['hora_fim']) ?></td>
                            <td><?= $e($reserva['finalidade']) ?></td>
                            <td><?= $e($reserva['status']) ?></td>
                            <td>
                                <?php if ($reserva['status'] === 'confirmada'): ?>

                                    <a
                                        class="botao"
                                        href="ReservaController.php?editar=<?= $e($reserva['id_reserva']) ?>"
                                    >
                                        Editar
                                    </a>

                                    <form
                                        method="POST"
                                        action="ReservaController.php"
                                        style="display: inline;"
                                        onsubmit="return confirm('Tem certeza que deseja cancelar esta reserva?');"
                                    >
                                        <input type="hidden" name="acao" value="cancelar">

                                        <input
                                            type="hidden"
                                            name="id_reserva"
                                            value="<?= $e($reserva['id_reserva']) ?>"
                                        >

                                        <button
                                            type="submit"
                                            style="background-color: #c0392b;"
                                        >
                                            Cancelar
                                        </button>
                                    </form>

                                <?php else: ?>

                                    <span>Reserva cancelada</span>

                                <?php endif; ?>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        <?php else: ?>

            <p>Nenhuma reserva cadastrada.</p>

        <?php endif; ?>

    </section>

</body>
</html>
