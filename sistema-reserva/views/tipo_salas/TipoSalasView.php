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
        $paginaAtiva = 'tipos_sala';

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
            <h1 class="page-title">Tipos de Sala</h1>

            <p class="page-subtitle">
                Cadastre e gerencie os tipos de sala do sistema.
            </p>

            <!-- CARD DE CADASTRO OU EDIÇÃO -->
            <div class="crud-card mb-4">

                <h2 class="crud-card-title">

                    <i class="bi <?= $tipoEdicao ? 'bi-pencil-square' : 'bi-plus-circle' ?>"></i>

                    <?= $tipoEdicao ? 'Editar Tipo de Sala' : 'Cadastrar Tipo de Sala' ?>

                </h2>

                <form action="<?= $controllerUrl ?>" method="POST">

                    <!-- ID utilizado durante a edição -->
                    <?php if ($tipoEdicao): ?>

                        <input
                            type="hidden"
                            name="id_tipo"
                            value="<?= htmlspecialchars($tipoEdicao['id_tipo']) ?>"
                        >

                    <?php endif; ?>

                    <!-- Define a ação do Controller -->
                    <input
                        type="hidden"
                        name="acao"
                        value="<?= $tipoEdicao ? 'atualizar' : 'criar' ?>"
                    >

                    <div class="row g-3">

                        <!-- Nome -->
                        <div class="col-md-6">

                            <label for="nome" class="form-label">
                                Nome do tipo de sala *
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                id="nome"
                                name="nome"
                                placeholder="Ex.: Laboratório"
                                value="<?= htmlspecialchars($tipoEdicao['nome'] ?? '') ?>"
                                required
                            >

                        </div>

                        <!-- Descrição -->
                        <div class="col-12">

                            <label for="descricao" class="form-label">
                                Descrição
                            </label>

                            <textarea
                                class="form-control"
                                id="descricao"
                                name="descricao"
                                rows="3"
                                placeholder="Informe uma descrição para o tipo de sala"
                            ><?= htmlspecialchars($tipoEdicao['descricao'] ?? '') ?></textarea>

                        </div>

                        <!-- Botões do formulário -->
                        <div class="col-12">

                            <div class="d-flex flex-wrap gap-2">

                                <button type="submit" class="btn btn-primary">

                                    <i class="bi <?= $tipoEdicao ? 'bi-check-lg' : 'bi-plus-lg' ?> me-1"></i>

                                    <?= $tipoEdicao ? 'Salvar Alterações' : 'Cadastrar' ?>

                                </button>

                                <?php if ($tipoEdicao): ?>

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


            <!-- CARD DE LISTAGEM -->
            <div class="crud-card">

                <h2 class="crud-card-title">
                    <i class="bi bi-list-ul"></i>
                    Tipos de Sala Cadastrados
                </h2>

                <?php if (count($tipos) > 0): ?>

                    <!-- Permite rolagem horizontal em telas menores -->
                    <div class="table-responsive">

                        <table class="table crud-table table-hover align-middle mb-0">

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

                                        <td class="fw-semibold">
                                            <?= htmlspecialchars($tipo['nome']) ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($tipo['descricao'] ?? '') ?>
                                        </td>

                                        <td>

                                            <div class="d-flex gap-2">

                                                <!-- Botão de editar -->
                                                <a
                                                    href="<?= $controllerUrl ?>?editar=<?= htmlspecialchars($tipo['id_tipo']) ?>"
                                                    class="btn btn-sm btn-outline-primary"
                                                    title="Editar"
                                                    aria-label="Editar tipo de sala"
                                                >
                                                    <i class="bi bi-pencil-square"></i>
                                                </a>

                                                <!-- Formulário de exclusão -->
                                                <form
                                                    action="<?= $controllerUrl ?>"
                                                    method="POST"
                                                    class="m-0"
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

                                                    <button
                                                        type="submit"
                                                        class="btn btn-sm btn-outline-danger"
                                                        title="Excluir"
                                                        aria-label="Excluir tipo de sala"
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

                        <p>Nenhum tipo de sala cadastrado.</p>

                    </div>

                <?php endif; ?>

            </div>

        </section>

    </main>

</div>

<!-- Componente de notificações -->
<?php require __DIR__ . '/../components/toast.php'; ?>

<!-- JavaScript do Bootstrap -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>