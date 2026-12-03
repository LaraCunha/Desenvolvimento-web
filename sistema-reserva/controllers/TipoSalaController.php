
<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/TipoSala.php';

// Criamos o objeto da Model, passando a conexão com o banco
$tipoSala = new TipoSala($pdo);

// Mensagem para apresentar na tela
$mensagem = '';

// Verifica se o formulário foi enviado
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $acao = $_POST['acao'] ?? '';

    try {

        // CREATE - Cadastrar
        if ($acao === 'criar') {

            $nome = trim($_POST['nome'] ?? '');
            $descricao = trim($_POST['descricao'] ?? '');

            if ($nome === '') {
                throw new Exception('O nome do tipo de sala é obrigatório.');
            }

            $tipoSala->criar($nome, $descricao);

            $mensagem = 'Tipo de sala cadastrado com sucesso!';
        }

        // UPDATE - Atualizar
        elseif ($acao === 'atualizar') {

            $id = $_POST['id_tipo'] ?? '';
            $nome = trim($_POST['nome'] ?? '');
            $descricao = trim($_POST['descricao'] ?? '');

            if ($nome === '') {
                throw new Exception('O nome do tipo de sala é obrigatório.');
            }

            if (!$tipoSala->buscarPorId($id)) {
                throw new Exception('Tipo de sala não encontrado.');
            }

            $tipoSala->atualizar($id, $nome, $descricao);

            $mensagem = 'Tipo de sala atualizado com sucesso!';
        }

        // DELETE - Excluir
        elseif ($acao === 'excluir') {

            $id = $_POST['id_tipo'] ?? '';

            if (!$tipoSala->buscarPorId($id)) {
                throw new Exception('Tipo de sala não encontrado.');
            }

            $tipoSala->excluir($id);

            $mensagem = 'Tipo de sala excluído com sucesso!';
        }

    } catch (PDOException $e) {

        $mensagem = 'Não foi possível realizar a operação. Verifique se existem salas vinculadas a este tipo.';

    } catch (Exception $e) {

        $mensagem = $e->getMessage();
    }
}

// READ - Busca todos os tipos de sala
$tipos = $tipoSala->listar();

// Se existir um ID na URL, busca o tipo para edição
$tipoEdicao = null;

if (isset($_GET['editar'])) {
    $tipoEdicao = $tipoSala->buscarPorId($_GET['editar']);
}

// Carrega a tela
require_once __DIR__ . '/../views/tipo_salas/TipoSalasView.php';
