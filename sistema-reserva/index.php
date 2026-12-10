<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Sistema de Reservas</title>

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
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="d-flex">

    <?php
        // Configurações do menu lateral
        $baseUrl = '';
        $paginaAtiva = 'painel';

        // Importa o componente do menu lateral
        require __DIR__ . '/views/components/sidebar.php';
    ?>

    <!-- Conteúdo principal -->
    <main class="main-content">

        <!-- Barra superior -->
        <header class="topbar">
            <span class="text-secondary">
                Sistema de Reservas de Salas
            </span>
        </header>

        <!-- Conteúdo do painel -->
        <section class="content-area">

            <h1 class="page-title">Painel</h1>

            <p class="page-subtitle">
                Bem-vinda ao sistema de gerenciamento de reservas.
            </p>

            <!-- Organização dos cards -->
            <div class="row g-4 mt-2">

                <!-- Card de reservas -->
                <div class="col-md-6 col-xl-3">
                    <div class="dashboard-card">

                        <div class="dashboard-icon">
                            <i class="bi bi-calendar-check"></i>
                        </div>

                        <h5>Reservas</h5>

                        <p>
                            Consulte, cadastre e gerencie as reservas de salas.
                        </p>

                        <a href="controllers/ReservaController.php">
                            Acessar reservas
                            <i class="bi bi-arrow-right"></i>
                        </a>

                    </div>
                </div>

                <!-- Card de tipos de sala -->
                <div class="col-md-6 col-xl-3">
                    <div class="dashboard-card">

                        <div class="dashboard-icon">
                            <i class="bi bi-tags"></i>
                        </div>

                        <h5>Tipos de sala</h5>

                        <p>
                            Cadastre e gerencie as categorias de salas.
                        </p>

                        <a href="controllers/TipoSalaController.php">
                            Acessar tipos de sala
                            <i class="bi bi-arrow-right"></i>
                        </a>

                    </div>
                </div>

                <!-- Card de salas -->
                <div class="col-md-6 col-xl-3">
                    <div class="dashboard-card">

                        <div class="dashboard-icon">
                            <i class="bi bi-door-open"></i>
                        </div>

                        <h5>Salas</h5>

                        <p>
                            Gerencie as salas disponíveis e suas características.
                        </p>

                        <a href="controllers/SalasController.php">
                            Acessar salas
                            <i class="bi bi-arrow-right"></i>
                        </a>

                    </div>
                </div>

                <!-- Card de equipamentos -->
                <div class="col-md-6 col-xl-3">
                    <div class="dashboard-card">

                        <div class="dashboard-icon">
                            <i class="bi bi-display"></i>
                        </div>

                        <h5>Equipamentos</h5>

                        <p>
                            Organize os equipamentos e suas associações às salas.
                        </p>

                        <a href="controllers/EquipamentosController.php">
                            Acessar equipamentos
                            <i class="bi bi-arrow-right"></i>
                        </a>

                    </div>
                </div>

            </div>

        </section>

    </main>

</div>

<!-- JavaScript do Bootstrap -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
