<?php

session_start();

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Reserva.php';

$reservaModel = new Reserva($pdo);

// =====================================================
// CADASTRAR RESERVA
// =====================================================

if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    ($_POST['acao'] ?? '') === 'criar'
) {
    try {

        $idSala = filter_var(
            $_POST['id_sala'] ?? null,
            FILTER_VALIDATE_INT
        );

        if (!$idSala || $idSala <= 0) {
            throw new InvalidArgumentException('Sala inválida.');
        }

        $data = $_POST['data_reserva'] ?? '';
        $horaInicio = $_POST['hora_inicio'] ?? '';
        $horaFim = $_POST['hora_fim'] ?? '';
        $finalidade = trim($_POST['finalidade'] ?? '');

        $reservaModel->criar(
            $idSala,
            $data,
            $horaInicio,
            $horaFim,
            $finalidade
        );

        // Mensagem de sucesso para o Toast
        $_SESSION['mensagem'] = 'Reserva cadastrada com sucesso!';
        $_SESSION['tipo_mensagem'] = 'sucesso';

    } catch (Throwable $e) {

        // Mensagem de erro para o Toast
        $_SESSION['mensagem'] = 'Erro: ' . $e->getMessage();
        $_SESSION['tipo_mensagem'] = 'erro';
    }

    // Redireciona para a tabela de reservas
    // Evita o reenvio do formulário ao atualizar a página
    header(
        'Location: ReservaController.php#card-reservas',
        true,
        303
    );

    exit;
}


// =====================================================
// ATUALIZAR RESERVA
// =====================================================

if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    ($_POST['acao'] ?? '') === 'atualizar'
) {
    try {

        $idReserva = filter_var(
            $_POST['id_reserva'] ?? null,
            FILTER_VALIDATE_INT
        );

        $idSala = filter_var(
            $_POST['id_sala'] ?? null,
            FILTER_VALIDATE_INT
        );

        if (!$idReserva || !$idSala) {
            throw new InvalidArgumentException(
                'Reserva ou sala inválida.'
            );
        }

        $reservaModel->atualizar(
            $idReserva,
            $idSala,
            $_POST['data_reserva'] ?? '',
            $_POST['hora_inicio'] ?? '',
            $_POST['hora_fim'] ?? '',
            $_POST['finalidade'] ?? ''
        );

        // Mensagem de sucesso para o Toast
        $_SESSION['mensagem'] = 'Reserva atualizada com sucesso!';
        $_SESSION['tipo_mensagem'] = 'sucesso';

    } catch (Throwable $e) {

        $_SESSION['mensagem'] = 'Erro: ' . $e->getMessage();
        $_SESSION['tipo_mensagem'] = 'erro';

        // Se ocorrer um erro, retorna ao formulário de edição
        if (!empty($idReserva) && $idReserva > 0) {

            header(
                'Location: ReservaController.php?editar=' .
                $idReserva . '#card-editar-reserva',
                true,
                303
            );

            exit;
        }
    }

    // Após salvar, retorna à tabela de reservas
    header(
        'Location: ReservaController.php#card-reservas',
        true,
        303
    );

    exit;
}


// =====================================================
// CANCELAR RESERVA
// =====================================================

if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    ($_POST['acao'] ?? '') === 'cancelar'
) {
    try {

        $idReserva = filter_var(
            $_POST['id_reserva'] ?? null,
            FILTER_VALIDATE_INT
        );

        if (!$idReserva || $idReserva <= 0) {
            throw new InvalidArgumentException(
                'Identificador de reserva inválido.'
            );
        }

        $reservaModel->cancelar($idReserva);

        // Mensagem de sucesso para o Toast
        $_SESSION['mensagem'] = 'Reserva cancelada com sucesso!';
        $_SESSION['tipo_mensagem'] = 'sucesso';

    } catch (Throwable $e) {

        $_SESSION['mensagem'] = 'Erro: ' . $e->getMessage();
        $_SESSION['tipo_mensagem'] = 'erro';
    }

    // Retorna diretamente à tabela de reservas
    header(
        'Location: ReservaController.php#card-reservas',
        true,
        303
    );

    exit;
}


// =====================================================
// RECUPERAR MENSAGENS TEMPORÁRIAS
// =====================================================

// Recupera as mensagens após o redirecionamento
$mensagem = $_SESSION['mensagem'] ?? '';
$tipoMensagem = $_SESSION['tipo_mensagem'] ?? '';

// Remove as mensagens para que o Toast não reapareça
// ao atualizar a página
unset(
    $_SESSION['mensagem'],
    $_SESSION['tipo_mensagem']
);


// =====================================================
// CARREGAR OPÇÕES DOS FILTROS
// =====================================================

$tiposSala = $reservaModel->listarTiposSala();
$equipamentosDisponiveis = $reservaModel->listarEquipamentos();
$predios = $reservaModel->listarPredios();
$andares = $reservaModel->listarAndares();


// =====================================================
// PESQUISAR SALAS
// =====================================================

$filtros = [
    'data' => $_GET['data'] ?? '',
    'hora_inicio' => $_GET['hora_inicio'] ?? '',
    'hora_fim' => $_GET['hora_fim'] ?? '',
    'capacidade' => $_GET['capacidade'] ?? '',
    'id_tipo' => $_GET['id_tipo'] ?? '',
    'predio' => $_GET['predio'] ?? '',
    'andar' => $_GET['andar'] ?? '',
    'equipamentos' => $_GET['equipamentos'] ?? []
];

// Garante que equipamentos seja sempre um array
if (!is_array($filtros['equipamentos'])) {
    $filtros['equipamentos'] = [];
}

// Valores iniciais da pesquisa
$resultadoPesquisa = null;
$salasEncontradas = [];
$tipoResultado = '';
$erroPesquisa = '';

// Só pesquisa quando data e horários foram informados
$pesquisaSolicitada =
    isset($_GET['data']) ||
    isset($_GET['hora_inicio']) ||
    isset($_GET['hora_fim']);

if ($pesquisaSolicitada) {

    try {

        if (
            $filtros['data'] === '' ||
            $filtros['hora_inicio'] === '' ||
            $filtros['hora_fim'] === ''
        ) {
            throw new InvalidArgumentException(
                'Informe a data, a hora de início e a hora de término.'
            );
        }

        if (
            $filtros['capacidade'] !== '' &&
            (
                !ctype_digit((string) $filtros['capacidade']) ||
                (int) $filtros['capacidade'] <= 0
            )
        ) {
            throw new InvalidArgumentException(
                'A capacidade mínima deve ser um número maior que zero.'
            );
        }

        $resultadoPesquisa = $reservaModel->pesquisarSalasDisponiveis(
            $filtros['data'],
            $filtros['hora_inicio'],
            $filtros['hora_fim'],
            $filtros['capacidade'],
            $filtros['id_tipo'],
            $filtros['predio'],
            $filtros['andar'],
            $filtros['equipamentos']
        );

        $salasEncontradas = $resultadoPesquisa['salas'];
        $tipoResultado = $resultadoPesquisa['tipo_resultado'];

    } catch (Throwable $e) {

        $erroPesquisa = $e->getMessage();
    }
}


// =====================================================
// SALA SELECIONADA PARA RESERVA
// =====================================================

$salaSelecionada = null;

if (isset($_GET['selecionar'])) {

    $idSalaSelecionada = filter_var(
        $_GET['selecionar'],
        FILTER_VALIDATE_INT
    );

    // Só permite selecionar uma sala que apareceu
    // nos resultados da pesquisa atual
    foreach ($salasEncontradas as $sala) {

        if ((int) $sala['id_sala'] === (int) $idSalaSelecionada) {

            $salaSelecionada = $sala;
            break;
        }
    }

    if (!$salaSelecionada) {

        $erroPesquisa = 'A sala selecionada não pertence aos resultados desta pesquisa.';
    }
}


// =====================================================
// CRIAR LINKS PARA SELEÇÃO DAS SALAS
// =====================================================

// Preserva os filtros pesquisados e direciona
// para o formulário de confirmação da reserva
foreach ($salasEncontradas as $indice => $sala) {

    $parametrosUrl = $filtros;
    $parametrosUrl['selecionar'] = $sala['id_sala'];

    $salasEncontradas[$indice]['url_selecionar'] =
        'ReservaController.php?' .
        http_build_query($parametrosUrl) .
        '#card-confirmar-reserva';
}


// =====================================================
// CARREGAR RESERVA PARA EDIÇÃO
// =====================================================

$reservaEdicao = null;
$salasAtivas = [];

if (isset($_GET['editar'])) {

    $idEdicao = filter_var(
        $_GET['editar'],
        FILTER_VALIDATE_INT
    );

    if (!$idEdicao || $idEdicao <= 0) {

        $erroPesquisa = 'Identificador de reserva inválido.';

    } else {

        $reservaEdicao = $reservaModel->buscarPorId($idEdicao);

        if (!$reservaEdicao) {

            $erroPesquisa = 'Reserva não encontrada.';

        } else {

            $salasAtivas = $reservaModel->listarSalasAtivas();
        }
    }
}


// =====================================================
// LISTAR RESERVAS CADASTRADAS
// =====================================================

$reservas = $reservaModel->listar();


// =====================================================
// PREPARAR ERROS DE PESQUISA PARA O TOAST
// =====================================================

// Caso exista um erro na pesquisa ou seleção,
// utiliza o mesmo componente de notificações
if ($erroPesquisa !== '' && $mensagem === '') {

    $mensagem = 'Erro: ' . $erroPesquisa;
    $tipoMensagem = 'erro';
}


// =====================================================
// CARREGAR A VIEW
// =====================================================

require_once __DIR__ . '/../views/reservas/ReservasView.php';