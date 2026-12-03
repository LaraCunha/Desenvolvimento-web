
<?php

class TipoSala
{
    private PDO $pdo;

    // Recebe a conexão com o banco
    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    // CREATE - Cadastrar tipo de sala
    public function criar($nome, $descricao)
    {
        $sql = "INSERT INTO tipos_sala (nome, descricao)
                VALUES (:nome, :descricao)";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':nome' => $nome,
            ':descricao' => $descricao
        ]);
    }

    // READ - Listar todos os tipos
    public function listar()
    {
        $sql = "SELECT * FROM tipos_sala ORDER BY nome";

        $stmt = $this->pdo->query($sql);

        return $stmt->fetchAll();
    }

    // READ - Buscar um tipo pelo ID
    public function buscarPorId($id)
    {
        $sql = "SELECT * FROM tipos_sala
                WHERE id_tipo = :id";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([':id' => $id]);

        return $stmt->fetch();
    }

    // UPDATE - Atualizar tipo de sala
    public function atualizar($id, $nome, $descricao)
    {
        $sql = "UPDATE tipos_sala
                SET nome = :nome,
                    descricao = :descricao
                WHERE id_tipo = :id";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':id' => $id,
            ':nome' => $nome,
            ':descricao' => $descricao
        ]);
    }

    // DELETE - Excluir tipo de sala
    public function excluir($id)
    {
        $sql = "DELETE FROM tipos_sala
                WHERE id_tipo = :id";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([':id' => $id]);
    }
}
