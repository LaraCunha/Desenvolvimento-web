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
        $paginaAtiva = 'salas';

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
            <h1 class="page-title">Salas</h1>

            <p class="page-subtitle">
                Cadastre e gerencie as salas disponíveis no sistema.
            </p>

            <!-- Componente de notificações -->
            <?php require __DIR__ . '/../components/toast.php'; ?>

            <!-- JavaScript do Bootstrap -->
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

            </body>
            </html>


            <!-- CARD DE CADASTRO OU EDIÇÃO -->
            <div class="crud-card mb-4">

                <h2 class="crud-card-title">

                    <i class="bi <?= $salaEdicao ? 'bi-pencil-square' : 'bi-plus-circle' ?>"></i>

                    <?= $salaEdicao ? 'Editar Sala' : 'Cadastrar Sala' ?>

                </h2>

                <form action="<?= $controllerUrl ?>" method="POST">

                    <!-- ID utilizado durante a edição -->
                    <?php if ($salaEdicao): ?>

                        <input
                            type="hidden"
                            name="id_sala"
                            value="<?= htmlspecialchars($salaEdicao['id_sala']) ?>"
                        >

                    <?php endif; ?>

                    <!-- Define a ação do Controller -->
                    <input
                        type="hidden"
                        name="acao"
                        value="<?= $salaEdicao ? 'atualizar' : 'criar' ?>"
                    >

                    <div class="row g-3">

                        <!-- Nome da sala -->
                        <div class="col-12 col-md-6">

                            <label for="nome" class="form-label">
                                Nome da sala *
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                id="nome"
                                name="nome"
                                placeholder="Ex.: Sala 301"
                                value="<?= htmlspecialchars($salaEdicao['nome'] ?? '') ?>"
                                required
                            >

                        </div>

                        <!-- Tipo de sala -->
                        <div class="col-12 col-md-6">

                            <label for="id_tipo" class="form-label">
                                Tipo de sala *
                            </label>

                            <select
                                class="form-select"
                                id="id_tipo"
                                name="id_tipo"
                                required
                            >

                                <option value="">
                                    Selecione um tipo
                                </option>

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

                        <!-- Capacidade -->
                        <div class="col-12 col-md-4">

                            <label for="capacidade" class="form-label">
                                Capacidade de pessoas *
                            </label>

                            <input
                                type="number"
                                class="form-control"
                                id="capacidade"
                                name="capacidade"
                                min="1"
                                placeholder="Ex.: 40"
                                value="<?= htmlspecialchars($salaEdicao['capacidade'] ?? '') ?>"
                                required
                            >

                        </div>

                        <!-- Prédio -->
                        <div class="col-12 col-md-4">

                            <label for="predio" class="form-label">
                                Prédio
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                id="predio"
                                name="predio"
                                placeholder="Ex.: 1"
                                value="<?= htmlspecialchars($salaEdicao['predio'] ?? '') ?>"
                            >

                        </div>

                        <!-- Andar -->
                        <div class="col-12 col-md-4">

                            <label for="andar" class="form-label">
                                Andar
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                id="andar"
                                name="andar"
                                placeholder="Ex.: 3"
                                value="<?= htmlspecialchars($salaEdicao['andar'] ?? '') ?>"
                            >

                        </div>

                        <!-- Status: aparece somente na edição -->
                        <?php if ($salaEdicao): ?>

                            <div class="col-12 col-md-4">

                                <label for="ativa" class="form-label">
                                    Status *
                                </label>

                                <select
                                    class="form-select"
                                    id="ativa"
                                    name="ativa"
                                    required
                                >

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

                        <?php endif; ?>

                        <!-- Botões do formulário -->
                        <div class="col-12">

                            <div class="d-flex flex-wrap gap-2">

                                <button type="submit" class="btn btn-primary">

                                    <i class="bi <?= $salaEdicao ? 'bi-check-lg' : 'bi-plus-lg' ?> me-1"></i>

                                    <?= $salaEdicao ? 'Salvar Alterações' : 'Cadastrar Sala' ?>

                                </button>

                                <?php if ($salaEdicao): ?>

                                    <a
                                        href="<?= $controllerUrl ?>"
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


            <!-- CARD DE LISTAGEM DAS SALAS -->
            <div class="crud-card">

                <h2 class="crud-card-title">
                    <i class="bi bi-list-ul"></i>
                    Salas Cadastradas
                </h2>

                <?php if (count($salas) > 0): ?>

                    <!-- Rolagem horizontal em telas menores -->
                    <div class="table-responsive">

                        <table class="table crud-table table-hover align-middle mb-0">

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

                                        <!-- ID -->
                                        <td>
                                            <?= htmlspecialchars($itemSala['id_sala']) ?>
                                        </td>

                                        <!-- Nome -->
                                        <td class="fw-semibold">
                                            <?= htmlspecialchars($itemSala['nome']) ?>
                                        </td>

                                        <!-- Capacidade -->
                                        <td>
                                            <i class="bi bi-people text-secondary me-1"></i>
                                            <?= htmlspecialchars($itemSala['capacidade']) ?>
                                        </td>

                                        <!-- Prédio -->
                                        <td>
                                            <?= htmlspecialchars($itemSala['predio'] ?? '') ?>
                                        </td>

                                        <!-- Andar -->
                                        <td>
                                            <?= htmlspecialchars($itemSala['andar'] ?? '') ?>
                                        </td>

                                        <!-- Tipo de sala -->
                                        <td>
                                            <?= htmlspecialchars($itemSala['nome_tipo']) ?>
                                        </td>

                                        <!-- Status da sala -->
                                        <td>

                                            <?php if ($itemSala['ativa']): ?>

                                                <span class="badge rounded-pill text-bg-success">
                                                    Ativa
                                                </span>

                                            <?php else: ?>

                                                <span class="badge rounded-pill text-bg-secondary">
                                                    Inativa
                                                </span>

                                            <?php endif; ?>

                                        </td>

                                        <!-- Ações -->
                                        <td>

                                            <div class="d-flex gap-2">

                                                <!-- Botão de editar -->
                                                <a
                                                    href="<?= $controllerUrl ?>?editar=<?= htmlspecialchars($itemSala['id_sala']) ?>"
                                                    class="btn btn-sm btn-outline-primary"
                                                    title="Editar"
                                                    aria-label="Editar sala"
                                                >
                                                    <i class="bi bi-pencil-square"></i>
                                                </a>

                                                <!-- Formulário de exclusão -->
                                                <form
                                                    action="<?= $controllerUrl ?>"
                                                    method="POST"
                                                    class="m-0"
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

                                                    <button
                                                        type="submit"
                                                        class="btn btn-sm btn-outline-danger"
                                                        title="Excluir"
                                                        aria-label="Excluir sala"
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

                    <!-- Mensagem quando não existem registros -->
                    <div class="crud-empty">

                        <i class="bi bi-inbox"></i>

                        <p>Nenhuma sala cadastrada.</p>

                    </div>

                <?php endif; ?>

            </div>

        </section>

    </main>

</div>

<!-- JavaScript do Bootstrap -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
