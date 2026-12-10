<?php

// Caminho relativo à raiz do sistema
$baseUrl = $baseUrl ?? '';

// Identifica a página atual
$paginaAtiva = $paginaAtiva ?? '';

// Páginas que pertencem ao submenu de cadastros
$paginasCadastro = [
    'tipos_sala',
    'salas',
    'equipamentos'
];

// Mantém o submenu aberto quando uma página de cadastro está ativa
$cadastroAberto = in_array($paginaAtiva, $paginasCadastro, true);

?>

<!-- Menu lateral -->
<aside class="sidebar">

    <!-- Logo do sistema -->
    <div class="sidebar-logo">
        <i class="bi bi-building"></i>
        <span>ReservaSalas</span>
    </div>

    <p class="sidebar-section">MENU PRINCIPAL</p>

    <nav class="sidebar-menu">

        <!-- Painel -->
        <a
            href="<?= $baseUrl ?>index.php"
            class="sidebar-link <?= $paginaAtiva === 'painel' ? 'active' : '' ?>"
        >
            <i class="bi bi-grid"></i>
            <span>Painel</span>
        </a>

        <!-- Reservas -->
        <a
            href="<?= $baseUrl ?>controllers/ReservaController.php"
            class="sidebar-link <?= $paginaAtiva === 'reservas' ? 'active' : '' ?>"
        >
            <i class="bi bi-calendar-check"></i>
            <span>Reservas</span>
        </a>

        <!-- Menu expansível de cadastros -->
        <button
            type="button"
            class="sidebar-link sidebar-toggle <?= $cadastroAberto ? '' : 'collapsed' ?>"
            data-bs-toggle="collapse"
            data-bs-target="#submenuCadastro"
            aria-expanded="<?= $cadastroAberto ? 'true' : 'false' ?>"
            aria-controls="submenuCadastro"
            aria-label="Cadastrar"
        >
            <i class="bi bi-folder-plus"></i>
            <span>Cadastrar</span>

            <!-- Seta que indica abertura do submenu -->
            <i class="bi bi-chevron-down submenu-arrow"></i>
        </button>

        <!-- Submenu de cadastros -->
        <div
            id="submenuCadastro"
            class="collapse <?= $cadastroAberto ? 'show' : '' ?>"
        >

            <div class="sidebar-submenu">

                <!-- Tipos de sala -->
                <a
                    href="<?= $baseUrl ?>controllers/TipoSalaController.php"
                    class="sidebar-link <?= $paginaAtiva === 'tipos_sala' ? 'active' : '' ?>"
                >
                    <i class="bi bi-tags"></i>
                    <span>Tipos de sala</span>
                </a>

                <!-- Salas -->
                <a
                    href="<?= $baseUrl ?>controllers/SalasController.php"
                    class="sidebar-link <?= $paginaAtiva === 'salas' ? 'active' : '' ?>"
                >
                    <i class="bi bi-door-open"></i>
                    <span>Salas</span>
                </a>

                <!-- Equipamentos -->
                <a
                    href="<?= $baseUrl ?>controllers/EquipamentosController.php"
                    class="sidebar-link <?= $paginaAtiva === 'equipamentos' ? 'active' : '' ?>"
                >
                    <i class="bi bi-display"></i>
                    <span>Equipamentos</span>
                </a>

            </div>

        </div>

    </nav>

</aside>
