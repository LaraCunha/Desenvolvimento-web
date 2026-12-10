<?php

// Endereço do Controller
$controllerUrl = 'EquipamentosController.php';

// Protege os textos exibidos na página
function escapar($valor)
{
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
}

// Verifica se estamos editando um equipamento
$editando = $equipamentoEdicao !== null;

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Equipamentos</title>

    <!-- Bootstrap -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <!-- Bootstrap Icons -->
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"
    >

    <!-- CSS do sistema -->
    <link rel="stylesheet" href="../style.css">

</head>

<body>

<div class="d-flex">

    <?php
        // Configurações do menu lateral
        $baseUrl = '../';
        $paginaAtiva = 'equipamentos';

        // Importa o componente do menu lateral
        require __DIR__ . '/../components/sidebar.php';
    ?>

    <!-- Conteúdo principal -->
    <main class="main-content">

        <!-- Barra superior -->
        <header class="topbar">
            <span class="text-secondary">
                Sistema de Reservas de Salas
            </span>
        </header>

        <section class="content-area">

            <!-- Título da página -->
            <h1 class="page-title">Equipamentos</h1>

            <p class="page-subtitle">
                Cadastre equipamentos e gerencie suas associações às salas.
            </p>

            <!-- Componente de notificações -->
            <?php require __DIR__ . '/../components/toast.php'; ?>


            <!-- ====================================== -->
            <!-- 1. CADASTRAR OU EDITAR EQUIPAMENTO     -->
            <!-- ====================================== -->

            <div class="crud-card mb-4">

                <h2 class="crud-card-title">

                    <i class="bi <?= $editando ? 'bi-pencil-square' : 'bi-plus-circle' ?>"></i>

                    <?= $editando ? 'Editar equipamento' : 'Cadastrar equipamento' ?>

                </h2>

                <form action="<?= escapar($controllerUrl) ?>" method="POST">

                    <!-- Define a ação do Controller -->
                    <input
                        type="hidden"
                        name="acao"
                        value="<?= $editando ? 'atualizar' : 'criar' ?>"
                    >

                    <!-- ID utilizado durante a edição -->
                    <?php if ($editando): ?>

                        <input
                            type="hidden"
                            name="id_equipamento"
                            value="<?= escapar($equipamentoEdicao['id_equipamento']) ?>"
                        >

                    <?php endif; ?>

                    <div class="row g-3">

                        <!-- Nome do equipamento -->
                        <div class="col-12 col-md-6">

                            <label for="nome" class="form-label">
                                Nome do equipamento *
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                id="nome"
                                name="nome"
                                value="<?= $editando ? escapar($equipamentoEdicao['nome']) : '' ?>"
                                placeholder="Ex.: Projetor multimídia"
                                required
                            >

                        </div>

                        <!-- Botões do formulário -->
                        <div class="col-12">

                            <div class="d-flex flex-wrap gap-2">

                                <button type="submit" class="btn btn-primary">

                                    <i class="bi <?= $editando ? 'bi-check-lg' : 'bi-plus-lg' ?> me-1"></i>

                                    <?= $editando ? 'Salvar alterações' : 'Cadastrar equipamento' ?>

                                </button>

                                <?php if ($editando): ?>

                                    <a
                                        href="<?= escapar($controllerUrl) ?>"
                                        class="btn btn-outline-secondary"
                                    >
                                        Cancelar edição
                                    </a>

                                <?php endif; ?>

                            </div>

                        </div>

                    </div>

                </form>

            </div>


            <!-- ====================================== -->
            <!-- 2. LISTAR EQUIPAMENTOS                 -->
            <!-- ====================================== -->

            <div class="crud-card mb-4">

                <h2 class="crud-card-title">
                    <i class="bi bi-list-ul"></i>
                    Equipamentos cadastrados
                </h2>

                <?php if (count($equipamentos) > 0): ?>

                    <div class="table-responsive">

                        <table class="table crud-table table-hover align-middle mb-0">

                            <thead>
                                <tr>
                                    <th>Equipamento</th>
                                    <th>Ações</th>
                                </tr>
                            </thead>

                            <tbody>

                                <?php foreach ($equipamentos as $item): ?>

                                    <tr>

                                        <!-- Nome do equipamento -->
                                        <td class="fw-semibold">

                                            <i class="bi bi-display text-secondary me-2"></i>

                                            <?= escapar($item['nome']) ?>

                                        </td>

                                        <!-- Ações -->
                                        <td>

                                            <div class="d-flex gap-2">

                                                <!-- Editar equipamento -->
                                                <a
                                                    href="<?= escapar($controllerUrl) ?>?editar=<?= escapar($item['id_equipamento']) ?>"
                                                    class="btn btn-sm btn-outline-primary"
                                                    title="Editar"
                                                    aria-label="Editar equipamento"
                                                >
                                                    <i class="bi bi-pencil-square"></i>
                                                </a>

                                                <!-- Excluir equipamento -->
                                                <form
                                                    action="<?= escapar($controllerUrl) ?>"
                                                    method="POST"
                                                    class="m-0"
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

                                                    <button
                                                        type="submit"
                                                        class="btn btn-sm btn-outline-danger"
                                                        title="Excluir"
                                                        aria-label="Excluir equipamento"
                                                    >
                                                        <i class="bi bi-trash"></i>
                                                    </button>

                                                </form>

                                            </div>

                                        </td>

                                    </tr>

                                <?php endforeach; ?>

                            </tbody>

                        </table>

                    </div>

                <?php else: ?>

                    <div class="crud-empty">

                        <i class="bi bi-inbox"></i>

                        <p>Nenhum equipamento cadastrado.</p>

                    </div>

                <?php endif; ?>

            </div>


            <!-- ====================================== -->
            <!-- 3. RELACIONAR EQUIPAMENTO A UMA SALA  -->
            <!-- ====================================== -->

            <div class="crud-card mb-4" id="card-relacionamento">

                <h2 class="crud-card-title" id="titulo-relacionamento">
                    <i class="bi bi-link-45deg"></i>
                    Relacionar equipamento a uma sala
                </h2>

                <p class="text-secondary small mb-4">
                    Selecione um equipamento já cadastrado,
                    escolha a sala e informe quantas unidades
                    estão disponíveis nela.
                </p>

                <?php if (count($equipamentos) > 0 && count($salas) > 0): ?>

                    <form action="<?= escapar($controllerUrl) ?>" method="POST" id="form-relacionamento">

                        <input
                            type="hidden"
                            name="acao"
                            id="acao-relacionamento"
                            value="relacionar"
                        >

                        <!-- IDs enviados quando os selects estiverem bloqueados -->
                        <input type="hidden" name="id_equipamento" id="equipamento-edicao" disabled>
                        <input type="hidden" name="id_sala" id="sala-edicao" disabled>

                        <div class="row g-3">

                            <!-- Selecionar equipamento -->
                            <div class="col-12 col-lg-4">

                                <label for="id_equipamento" class="form-label">
                                    Equipamento *
                                </label>

                                <select
                                    class="form-select"
                                    name="id_equipamento"
                                    id="id_equipamento"
                                    required
                                >

                                    <option value="">
                                        Selecione um equipamento
                                    </option>

                                    <?php foreach ($equipamentos as $item): ?>

                                        <option value="<?= escapar($item['id_equipamento']) ?>">

                                            <?= escapar($item['nome']) ?>

                                        </option>

                                    <?php endforeach; ?>

                                </select>

                            </div>

                            <!-- Selecionar sala -->
                            <div class="col-12 col-lg-6">

                                <label for="id_sala" class="form-label">
                                    Sala *
                                </label>

                                <select
                                    class="form-select"
                                    name="id_sala"
                                    id="id_sala"
                                    required
                                >

                                    <option value="">
                                        Selecione uma sala
                                    </option>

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

                            <!-- Quantidade -->
                            <div class="col-12 col-lg-2">

                                <label for="quantidade" class="form-label">
                                    Quantidade *
                                </label>

                                <input
                                    type="number"
                                    class="form-control"
                                    id="quantidade"
                                    name="quantidade"
                                    min="1"
                                    value="1"
                                    required
                                >

                            </div>

                            <!-- Botão de relacionamento -->
                            <div class="col-12">

                                <button type="submit" class="btn btn-primary" id="botao-relacionamento">

                                    <i class="bi bi-link-45deg me-1"></i>

                                    Relacionar à sala

                                </button>

                                <button type="button" class="btn btn-outline-secondary d-none"
                                    id="cancelar-relacionamento" onclick="cancelarEdicaoAssociacao()">
                                    Cancelar edição
                                </button>

                            </div>

                        </div>

                    </form>

                <?php elseif (count($equipamentos) === 0): ?>

                    <div class="alert alert-warning mb-0">

                        <i class="bi bi-exclamation-circle me-2"></i>

                        Cadastre um equipamento antes de criar uma associação.

                    </div>

                <?php else: ?>

                    <div class="alert alert-warning mb-0">

                        <i class="bi bi-exclamation-circle me-2"></i>

                        Cadastre uma sala antes de criar uma associação.

                    </div>

                <?php endif; ?>

            </div>


            <!-- ====================================== -->
            <!-- 4. LISTAR ASSOCIAÇÕES EXISTENTES      -->
            <!-- ====================================== -->

            <div class="crud-card" id="card-associacoes">

                <h2 class="crud-card-title">
                    <i class="bi bi-diagram-3"></i>
                    Equipamentos relacionados às salas
                </h2>

                <?php if (count($associacoesEquipamentos) > 0): ?>

                    <div class="table-responsive">

                        <table class="table crud-table table-hover align-middle mb-0">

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

                                        <!-- Equipamento -->
                                        <td class="fw-semibold">
                                            <?= escapar($associacao['nome_equipamento']) ?>
                                        </td>

                                        <!-- Sala -->
                                        <td>
                                            <?= escapar($associacao['nome_sala']) ?>
                                        </td>

                                        <!-- Prédio -->
                                        <td>
                                            <?= escapar($associacao['predio'] ?: 'Não informado') ?>
                                        </td>

                                        <!-- Andar -->
                                        <td>
                                            <?= escapar($associacao['andar'] ?: 'Não informado') ?>
                                        </td>

                                        <!-- Quantidade de equipamentos na sala -->
                                        <td>
                                            <?= escapar($associacao['quantidade']) ?>
                                        </td>

                                        <!-- Ações -->
                                        <td>

                                            <div class="d-flex gap-2">

                                                <!-- Editar associação -->
                                                <button type="button" class="btn btn-sm btn-outline-primary"
                                                    title="Editar associação" aria-label="Editar associação"
                                                    data-equipamento="<?= escapar($associacao['id_equipamento']) ?>"
                                                    data-sala="<?= escapar($associacao['id_sala']) ?>"
                                                    data-quantidade="<?= escapar($associacao['quantidade']) ?>"
                                                    onclick="editarAssociacao(this)">
                                                    <i class="bi bi-pencil-square"></i>
                                                </button>

                                                <!-- Remover somente a associação -->
                                                <form
                                                    action="<?= escapar($controllerUrl) ?>"
                                                    method="POST"
                                                    class="m-0"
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
    
                                                    <button
                                                        type="submit"
                                                        class="btn btn-sm btn-outline-danger"
                                                        title="Remover associação"
                                                        aria-label="Remover associação"
                                                    >
                                                        <i class="bi bi-trash"></i>
                                                    </button>
    
                                                </form>
                                            </div>

                                        </td>

                                    </tr>

                                <?php endforeach; ?>

                            </tbody>

                        </table>

                    </div>

                <?php else: ?>

                    <div class="crud-empty">

                        <i class="bi bi-diagram-3"></i>

                        <p>Nenhum equipamento relacionado a uma sala.</p>

                    </div>

                <?php endif; ?>

            </div>

        </section>

    </main>

</div>

<!-- JavaScript do Bootstrap -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // Preenche o formulário existente para editar somente a quantidade.
    function editarAssociacao(botao) {
        const form = document.getElementById('form-relacionamento');
        if (!form) return;

        const equipamento = document.getElementById('id_equipamento');
        const sala = document.getElementById('id_sala');
        const quantidade = document.getElementById('quantidade');
        equipamento.value = botao.dataset.equipamento;
        sala.value = botao.dataset.sala;
        quantidade.value = botao.dataset.quantidade;

        // Campos desabilitados não são enviados no POST.
        equipamento.disabled = true;
        sala.disabled = true;
        const equipamentoEdicao = document.getElementById('equipamento-edicao');
        const salaEdicao = document.getElementById('sala-edicao');
        equipamentoEdicao.value = botao.dataset.equipamento;
        salaEdicao.value = botao.dataset.sala;
        equipamentoEdicao.disabled = false;
        salaEdicao.disabled = false;

        // Reaproveita a ação já implementada no Controller.
        document.getElementById('acao-relacionamento').value = 'atualizar_quantidade';
        document.getElementById('titulo-relacionamento').innerHTML =
            '<i class="bi bi-pencil-square"></i> Editar associação';
        document.getElementById('botao-relacionamento').innerHTML =
            '<i class="bi bi-check-lg me-1"></i> Salvar alterações';
        document.getElementById('cancelar-relacionamento').classList.remove('d-none');
        document.getElementById('card-relacionamento').scrollIntoView({behavior: 'smooth', block: 'start'});
        quantidade.focus({preventScroll: true});
    }

    // Restaura o formulário de criação de associações.
    function cancelarEdicaoAssociacao() {
        document.getElementById('form-relacionamento').reset();
        document.getElementById('id_equipamento').disabled = false;
        document.getElementById('id_sala').disabled = false;
        for (const id of ['equipamento-edicao', 'sala-edicao']) {
            const campo = document.getElementById(id);
            campo.value = '';
            campo.disabled = true;
        }
        document.getElementById('acao-relacionamento').value = 'relacionar';
        document.getElementById('titulo-relacionamento').innerHTML =
            '<i class="bi bi-link-45deg"></i> Relacionar equipamento a uma sala';
        document.getElementById('botao-relacionamento').innerHTML =
            '<i class="bi bi-link-45deg me-1"></i> Relacionar à sala';
        document.getElementById('cancelar-relacionamento').classList.add('d-none');
    }
</script>

</body>
</html>