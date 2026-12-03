
<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Salas.php';

// Cria o objeto da Model
$sala = new Sala($pdo);

$mensagem = '';

// Verifica se o formulário foi enviado
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $acao = $_POST['acao'] ?? '';

    try {

        // CREATE - Cadastrar sala
        if ($acao === 'criar') {

            $nome = trim($_POST['nome'] ?? '');
            $capacidade = $_POST['capacidade'] ?? '';
            $predio = trim($_POST['predio'] ?? '');
            $andar = trim($_POST['andar'] ?? '');
            $idTipo = $_POST['id_tipo'] ?? '';

            if ($nome === '') {
                throw new Exception('O nome da sala é obrigatório.');
            }

            if (!filter_var($capacidade, FILTER_VALIDATE_INT) || $capacidade <= 0) {
                throw new Exception('Informe uma capacidade válida.');
            }

            $tiposDisponiveis = array_column($sala->listarTipos(), 'id_tipo');

            if (!in_array((int)$idTipo, array_map('intval', $tiposDisponiveis), true)) {
                throw new Exception('Selecione um tipo de sala válido.');
            }

            $sala->criar(
                $nome,
                $capacidade,
                $predio,
                $andar,
                $idTipo
            );

            $mensagem = 'Sala cadastrada com sucesso!';
        }

        // UPDATE - Atualizar sala
        elseif ($acao === 'atualizar') {

            $id = $_POST['id_sala'] ?? '';
            $nome = trim($_POST['nome'] ?? '');
            $capacidade = $_POST['capacidade'] ?? '';
            $predio = trim($_POST['predio'] ?? '');
            $andar = trim($_POST['andar'] ?? '');
            $idTipo = $_POST['id_tipo'] ?? '';
            $ativa = $_POST['ativa'] ?? '';

            if (!filter_var($id, FILTER_VALIDATE_INT) || !$sala->buscarPorId($id)) {
                throw new Exception('Sala não encontrada.');
            }

            if ($nome === '') {
                throw new Exception('O nome da sala é obrigatório.');
            }

            if (!filter_var($capacidade, FILTER_VALIDATE_INT) || $capacidade <= 0) {
                throw new Exception('Informe uma capacidade válida.');
            }

            if (!in_array($ativa, ['0', '1'], true)) {
                throw new Exception('Selecione um status válido.');
            }

            $sala->atualizar(
                $id,
                $nome,
                $capacidade,
                $predio,
                $andar,
                $idTipo,
                $ativa
            );

            $mensagem = 'Sala atualizada com sucesso!';
        }

        // DELETE - Excluir sala
        elseif ($acao === 'excluir') {

            $id = $_POST['id_sala'] ?? '';

            if (!filter_var($id, FILTER_VALIDATE_INT) || !$sala->buscarPorId($id)) {
                throw new Exception('Sala não encontrada.');
            }

            $sala->excluir($id);

            $mensagem = 'Sala excluída com sucesso!';
        }

    } catch (PDOException $e) {

        $mensagem = 'Não foi possível realizar a operação. Verifique se existem reservas ou equipamentos vinculados a esta sala.';

    } catch (Exception $e) {

        $mensagem = $e->getMessage();
    }
}

// READ - Busca as salas e os tipos cadastrados
$salas = $sala->listar();
$tiposSala = $sala->listarTipos();

// Busca uma sala para edição, caso tenha sido selecionada
$salaEdicao = null;

if (isset($_GET['editar'])) {
    $salaEdicao = $sala->buscarPorId($_GET['editar']);
}

// Carrega a View
require_once __DIR__ . '/../views/salas/SalasView.php';
