
<?php

class Equipamento
{
    private PDO $pdo;

    // Recebe a conexão com o banco de dados
    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    // CREATE - Cadastrar equipamento
    public function criar($nome)
    {
        $sql = "INSERT INTO equipamentos (nome)
                VALUES (:nome)";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':nome' => $nome
        ]);
    }

    // READ - Listar todos os equipamentos
    public function listar()
    {
        $sql = "SELECT *
                FROM equipamentos
                ORDER BY nome";

        $stmt = $this->pdo->query($sql);

        return $stmt->fetchAll();
    }

    // READ - Buscar equipamento pelo ID
    public function buscarPorId($id)
    {
        $sql = "SELECT *
                FROM equipamentos
                WHERE id_equipamento = :id";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            ':id' => $id
        ]);

        return $stmt->fetch();
    }

    // UPDATE - Atualizar nome do equipamento
    public function atualizar($id, $nome)
    {
        $sql = "UPDATE equipamentos
                SET nome = :nome
                WHERE id_equipamento = :id";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':id' => $id,
            ':nome' => $nome
        ]);
    }

    // DELETE - Excluir equipamento e suas associações
    public function excluir($id)
    {
        $this->pdo->beginTransaction();

        try {

            // Primeiro remove as associações com as salas
            $sql = "DELETE FROM sala_equipamentos
                    WHERE id_equipamento = :id";

            $stmt = $this->pdo->prepare($sql);

            $stmt->execute([
                ':id' => $id
            ]);

            // Depois exclui o equipamento
            $sql = "DELETE FROM equipamentos
                    WHERE id_equipamento = :id";

            $stmt = $this->pdo->prepare($sql);

            $stmt->execute([
                ':id' => $id
            ]);

            $this->pdo->commit();

            return true;

        } catch (Exception $e) {

            $this->pdo->rollBack();

            throw $e;
        }
    }

    // READ - Listar salas disponíveis para associação
    public function listarSalas()
    {
        $sql = "SELECT id_sala, nome, predio, andar
                FROM salas
                ORDER BY predio, andar, nome";

        $stmt = $this->pdo->query($sql);

        return $stmt->fetchAll();
    }

    // CREATE - Relacionar um equipamento a uma sala
    public function relacionarSala($idEquipamento, $idSala, $quantidade)
    {
        $sql = "INSERT INTO sala_equipamentos
                (id_sala, id_equipamento, quantidade)
                VALUES
                (:id_sala, :id_equipamento, :quantidade)";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':id_sala' => $idSala,
            ':id_equipamento' => $idEquipamento,
            ':quantidade' => $quantidade
        ]);
    }

    // READ - Listar salas relacionadas a um equipamento
    public function listarSalasDoEquipamento($idEquipamento)
    {
        $sql = "SELECT
                    s.id_sala,
                    s.nome,
                    s.predio,
                    s.andar,
                    se.quantidade
                FROM sala_equipamentos se
                INNER JOIN salas s
                    ON se.id_sala = s.id_sala
                WHERE se.id_equipamento = :id
                ORDER BY s.predio, s.andar, s.nome";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            ':id' => $idEquipamento
        ]);

        return $stmt->fetchAll();
    }

    // UPDATE - Alterar a quantidade de equipamentos em uma sala
    public function atualizarQuantidade($idEquipamento, $idSala, $quantidade)
    {
        $sql = "UPDATE sala_equipamentos
                SET quantidade = :quantidade
                WHERE id_equipamento = :id_equipamento
                AND id_sala = :id_sala";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':quantidade' => $quantidade,
            ':id_equipamento' => $idEquipamento,
            ':id_sala' => $idSala
        ]);
    }

    // DELETE - Remover associação entre equipamento e sala
    public function removerAssociacao($idEquipamento, $idSala)
    {
        $sql = "DELETE FROM sala_equipamentos
                WHERE id_equipamento = :id_equipamento
                AND id_sala = :id_sala";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':id_equipamento' => $idEquipamento,
            ':id_sala' => $idSala
        ]);
    }
}
