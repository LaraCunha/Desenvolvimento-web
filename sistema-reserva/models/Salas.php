
<?php

class Sala
{
    private PDO $pdo;

    // Recebe a conexão com o banco
    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    // CREATE - Cadastrar sala
    public function criar($nome, $capacidade, $predio, $andar, $idTipo)
    {
        $sql = "INSERT INTO salas
                (nome, capacidade, predio, andar, id_tipo)
                VALUES
                (:nome, :capacidade, :predio, :andar, :id_tipo)";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':nome' => $nome,
            ':capacidade' => $capacidade,
            ':predio' => $predio,
            ':andar' => $andar,
            ':id_tipo' => $idTipo
        ]);
    }

    // READ - Listar todas as salas
    public function listar()
    {
        $sql = "SELECT salas.*, tipos_sala.nome AS nome_tipo
                FROM salas
                INNER JOIN tipos_sala
                ON salas.id_tipo = tipos_sala.id_tipo
                ORDER BY salas.nome";

        $stmt = $this->pdo->query($sql);

        return $stmt->fetchAll();
    }

    // READ - Buscar uma sala pelo ID
    public function buscarPorId($id)
    {
        $sql = "SELECT *
                FROM salas
                WHERE id_sala = :id";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([':id' => $id]);

        return $stmt->fetch();
    }

    // READ - Listar tipos de sala para o formulário
    public function listarTipos()
    {
        $sql = "SELECT * FROM tipos_sala ORDER BY nome";

        $stmt = $this->pdo->query($sql);

        return $stmt->fetchAll();
    }

    // UPDATE - Atualizar sala
    public function atualizar($id, $nome, $capacidade, $predio, $andar, $idTipo, $ativa)
    {
        $sql = "UPDATE salas
                SET nome = :nome,
                    capacidade = :capacidade,
                    predio = :predio,
                    andar = :andar,
                    id_tipo = :id_tipo,
                    ativa = :ativa
                WHERE id_sala = :id";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':id' => $id,
            ':nome' => $nome,
            ':capacidade' => $capacidade,
            ':predio' => $predio,
            ':andar' => $andar,
            ':id_tipo' => $idTipo,
            ':ativa' => $ativa
        ]);
    }

    // DELETE - Excluir sala
    public function excluir($id)
    {
        $sql = "DELETE FROM salas
                WHERE id_sala = :id";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([':id' => $id]);
    }
}
