<?php

session_start();

// Inclui a conexão e a Model
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Equipamentos.php';

// Cria o objeto de equipamentos
$equipamento = new Equipamento($pdo);

// Processa as operações enviadas pelos formulários
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $acao = $_POST['acao'] ?? '';

    try {

        // CADASTRAR EQUIPAMENTO
        if ($acao === 'criar') {

            $nome = trim($_POST['nome'] ?? '');

            if ($nome === '') {
                throw new Exception('Informe o nome do equipamento.');
            }

            $equipamento->criar($nome);

            $_SESSION['mensagem'] = 'Equipamento cadastrado com sucesso!';
        }

        // EDITAR EQUIPAMENTO
        elseif ($acao === 'atualizar') {

            $id = filter_var(
                $_POST['id_equipamento'] ?? null,
                FILTER_VALIDATE_INT
            );

            $nome = trim($_POST['nome'] ?? '');

            if (!$id || $nome === '') {
                throw new Exception('Informe um equipamento válido e seu nome.');
            }

            if (!$equipamento->buscarPorId($id)) {
                throw new Exception('Equipamento não encontrado.');
            }

            $equipamento->atualizar($id, $nome);

            $_SESSION['mensagem'] = 'Equipamento atualizado com sucesso!';
        }

        // EXCLUIR EQUIPAMENTO
        elseif ($acao === 'excluir') {

            $id = filter_var(
                $_POST['id_equipamento'] ?? null,
                FILTER_VALIDATE_INT
            );

            if (!$id || !$equipamento->buscarPorId($id)) {
                throw new Exception('Equipamento não encontrado.');
            }

            // A Model também remove as associações desse equipamento
            $equipamento->excluir($id);

            $_SESSION['mensagem'] = 'Equipamento excluído com sucesso!';
        }

        // RELACIONAR EQUIPAMENTO A UMA SALA
        elseif ($acao === 'relacionar') {

            $idEquipamento = filter_var(
                $_POST['id_equipamento'] ?? null,
                FILTER_VALIDATE_INT
            );

            $idSala = filter_var(
                $_POST['id_sala'] ?? null,
                FILTER_VALIDATE_INT
            );

            $quantidade = filter_var(
                $_POST['quantidade'] ?? null,
                FILTER_VALIDATE_INT
            );

            if (!$idEquipamento || !$idSala || $quantidade === false || $quantidade < 1) {
                throw new Exception('Selecione um equipamento, uma sala e uma quantidade válida.');
            }

            if (!$equipamento->buscarPorId($idEquipamento)) {
                throw new Exception('Equipamento não encontrado.');
            }

            // Confirma que a sala existe
            $salas = $equipamento->listarSalas();
            $salaExiste = false;

            foreach ($salas as $sala) {
                if ((int) $sala['id_sala'] === $idSala) {
                    $salaExiste = true;
                    break;
                }
            }

            if (!$salaExiste) {
                throw new Exception('Sala não encontrada.');
            }

            // Verifica se a associação já existe
            $associacoes = $equipamento->listarSalasDoEquipamento($idEquipamento);
            $associacaoExiste = false;

            foreach ($associacoes as $associacao) {

                if ((int) $associacao['id_sala'] === $idSala) {
                    $associacaoExiste = true;
                    break;
                }
            }

            if ($associacaoExiste) {

                // Se já existe, atualiza a quantidade
                $equipamento->atualizarQuantidade(
                    $idEquipamento,
                    $idSala,
                    $quantidade
                );

                $_SESSION['mensagem'] = 'Quantidade da associação atualizada com sucesso!';

            } else {

                // Se não existe, cria uma nova associação
                $equipamento->relacionarSala(
                    $idEquipamento,
                    $idSala,
                    $quantidade
                );

                $_SESSION['mensagem'] = 'Equipamento relacionado à sala com sucesso!';
            }
        }

        // ALTERAR QUANTIDADE DE UMA ASSOCIAÇÃO
        elseif ($acao === 'atualizar_quantidade') {

            $idEquipamento = filter_var(
                $_POST['id_equipamento'] ?? null,
                FILTER_VALIDATE_INT
            );

            $idSala = filter_var(
                $_POST['id_sala'] ?? null,
                FILTER_VALIDATE_INT
            );

            $quantidade = filter_var(
                $_POST['quantidade'] ?? null,
                FILTER_VALIDATE_INT
            );

            if (!$idEquipamento || !$idSala || $quantidade === false || $quantidade < 1) {
                throw new Exception('Informe uma quantidade válida.');
            }

            if (!$equipamento->buscarPorId($idEquipamento)) {
                throw new Exception('Equipamento não encontrado.');
            }

            $associacoes = $equipamento->listarSalasDoEquipamento($idEquipamento);
            $associacaoExiste = false;

            foreach ($associacoes as $associacao) {
                if ((int) $associacao['id_sala'] === $idSala) {
                    $associacaoExiste = true;
                    break;
                }
            }

            if (!$associacaoExiste) {
                throw new Exception('Essa associação não foi encontrada.');
            }

            $equipamento->atualizarQuantidade(
                $idEquipamento,
                $idSala,
                $quantidade
            );

            $_SESSION['mensagem'] = 'Quantidade atualizada com sucesso!';
        }

        // REMOVER ASSOCIAÇÃO
        elseif ($acao === 'remover_associacao') {

            $idEquipamento = filter_var(
                $_POST['id_equipamento'] ?? null,
                FILTER_VALIDATE_INT
            );

            $idSala = filter_var(
                $_POST['id_sala'] ?? null,
                FILTER_VALIDATE_INT
            );

            if (!$idEquipamento || !$idSala) {
                throw new Exception('Associação inválida.');
            }

            if (!$equipamento->buscarPorId($idEquipamento)) {
                throw new Exception('Equipamento não encontrado.');
            }

            $associacoes = $equipamento->listarSalasDoEquipamento($idEquipamento);
            $associacaoExiste = false;

            foreach ($associacoes as $associacao) {
                if ((int) $associacao['id_sala'] === $idSala) {
                    $associacaoExiste = true;
                    break;
                }
            }

            if (!$associacaoExiste) {
                throw new Exception('Associação não encontrada.');
            }

            $equipamento->removerAssociacao($idEquipamento, $idSala);

            $_SESSION['mensagem'] = 'Associação removida com sucesso!';
        }

        else {
            throw new Exception('Operação não reconhecida.');
        }

    } catch (Throwable $e) {

        $_SESSION['mensagem'] = 'Erro: ' . $e->getMessage();
    }


    // ==========================================
    // REDIRECIONAMENTO APÓS ENVIO DO FORMULÁRIO
    // ==========================================

    // Identifica as operações relacionadas às associações
    $acoesAssociacao = [
        'relacionar',
        'atualizar_quantidade',
        'remover_associacao'
    ];

    // Define o destino de acordo com a operação realizada
    if (in_array($acao, $acoesAssociacao, true)) {

        // Redireciona para a segunda tabela da página
        header(
            'Location: EquipamentosController.php#card-associacoes',
            true,
            303
        );

    } else {

        // Redireciona para o início da página
        header(
            'Location: EquipamentosController.php',
            true,
            303
        );
    }

    // Encerra o POST para evitar operações duplicadas
    // ao atualizar a página
    exit;
}


// Recupera mensagem da última operação
$mensagem = $_SESSION['mensagem'] ?? '';
unset($_SESSION['mensagem']);


// Busca os dados para exibir na página
$equipamentos = $equipamento->listar();
$salas = $equipamento->listarSalas();


// Organiza todas as associações existentes
$associacoesEquipamentos = [];

foreach ($equipamentos as $item) {

    $associacoes = $equipamento->listarSalasDoEquipamento(
        $item['id_equipamento']
    );

    foreach ($associacoes as $associacao) {

        $associacoesEquipamentos[] = [
            'id_equipamento' => $item['id_equipamento'],
            'nome_equipamento' => $item['nome'],
            'id_sala' => $associacao['id_sala'],
            'nome_sala' => $associacao['nome'],
            'predio' => $associacao['predio'],
            'andar' => $associacao['andar'],
            'quantidade' => $associacao['quantidade']
        ];
    }
}


// Verifica se algum equipamento está sendo editado
$equipamentoEdicao = null;

if (isset($_GET['editar'])) {

    $idEdicao = filter_var(
        $_GET['editar'],
        FILTER_VALIDATE_INT
    );

    if ($idEdicao) {
        $equipamentoEdicao = $equipamento->buscarPorId($idEdicao);
    }
}


// Inclui a View
require_once __DIR__ . '/../views/equipamentos/EquipamentosView.php';