
<?php

class Reserva
{
    private PDO $pdo;

    // Recebe a conexão com o banco de dados
    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    // =====================================================
    // PESQUISA DE SALAS DISPONÍVEIS
    // =====================================================

    public function pesquisarSalasDisponiveis(
        $data,
        $horaInicio,
        $horaFim,
        $capacidadeMinima = null,
        $idTipo = null,
        $predio = null,
        $andar = null,
        $equipamentos = []
    ) {
        // Valida os dados da pesquisa
        $this->validarPeriodo($data, $horaInicio, $horaFim);

        $equipamentos = array_values(array_unique(
            array_filter(array_map('intval', $equipamentos), fn($id) => $id > 0)
        ));

        // Primeiro tenta encontrar salas que atendam a TODOS os requisitos
        $salas = $this->executarBusca(
            $data,
            $horaInicio,
            $horaFim,
            $capacidadeMinima,
            $idTipo,
            $predio,
            $andar,
            $equipamentos,
            'exata'
        );

        // Se encontrou salas exatas, retorna somente elas
        if (count($salas) > 0) {
            return [
                'tipo_resultado' => 'exatas',
                'salas' => $salas
            ];
        }

        // Se não encontrou nenhuma sala exata,
        // tenta encontrar salas semelhantes
        if (count($equipamentos) > 0) {
            $salas = $this->executarBusca(
                $data,
                $horaInicio,
                $horaFim,
                $capacidadeMinima,
                $idTipo,
                $predio,
                $andar,
                $equipamentos,
                'semelhante'
            );

            if (count($salas) > 0) {
                return [
                    'tipo_resultado' => 'semelhantes',
                    'salas' => $salas
                ];
            }
        }

        // Nenhuma sala encontrada
        return [
            'tipo_resultado' => 'nenhuma',
            'salas' => []
        ];
    }

    // Executa a busca exata ou semelhante
    private function executarBusca(
        $data,
        $horaInicio,
        $horaFim,
        $capacidadeMinima,
        $idTipo,
        $predio,
        $andar,
        $equipamentos,
        $modo
    ) {
        $parametros = [
            ':data' => $data,
            ':hora_inicio' => $horaInicio,
            ':hora_fim' => $horaFim
        ];

        // Quantidade de equipamentos solicitados que cada sala possui
        $subconsultaEquipamentos = "
            (
                SELECT COUNT(DISTINCT se.id_equipamento)
                FROM sala_equipamentos se
                WHERE se.id_sala = s.id_sala
        ";

        if (count($equipamentos) > 0) {
            $placeholders = [];

            foreach ($equipamentos as $i => $idEquipamento) {
                $placeholder = ':equipamento_' . $i;
                $placeholders[] = $placeholder;
                $parametros[$placeholder] = $idEquipamento;
            }

            $subconsultaEquipamentos .= "
                AND se.id_equipamento IN (" . implode(', ', $placeholders) . ")
            ";
        } else {
            $subconsultaEquipamentos .= " AND 1 = 0 ";
        }

        $subconsultaEquipamentos .= ")";

        // Consulta principal
        $sql = "
            SELECT
                s.id_sala,
                s.nome,
                s.capacidade,
                s.predio,
                s.andar,
                s.id_tipo,
                s.ativa,
                ts.nome AS tipo_sala,
                $subconsultaEquipamentos AS equipamentos_compativeis

            FROM salas s

            INNER JOIN tipos_sala ts
                ON ts.id_tipo = s.id_tipo

            WHERE s.ativa = 1

            AND NOT EXISTS (
                SELECT 1
                FROM reservas r
                WHERE r.id_sala = s.id_sala
                AND r.data_reserva = :data
                AND r.status = 'confirmada'
                AND r.hora_inicio < :hora_fim
                AND r.hora_fim > :hora_inicio
            )
        ";

        // Filtro de capacidade mínima
        if ($capacidadeMinima !== null && $capacidadeMinima !== '') {
            $sql .= " AND s.capacidade >= :capacidade ";
            $parametros[':capacidade'] = (int) $capacidadeMinima;
        }

        // Filtro por tipo de sala
        if ($idTipo !== null && $idTipo !== '') {
            $sql .= " AND s.id_tipo = :id_tipo ";
            $parametros[':id_tipo'] = (int) $idTipo;
        }

        // Filtro por prédio
        if ($predio !== null && $predio !== '') {
            $sql .= " AND s.predio = :predio ";
            $parametros[':predio'] = $predio;
        }

        // Filtro por andar
        if ($andar !== null && $andar !== '') {
            $sql .= " AND s.andar = :andar ";
            $parametros[':andar'] = $andar;
        }

        // Filtro de equipamentos
        if (count($equipamentos) > 0) {

            if ($modo === 'exata') {
                // A sala precisa possuir TODOS os equipamentos solicitados
                $sql .= " AND $subconsultaEquipamentos = :total_equipamentos ";
                $parametros[':total_equipamentos'] = count($equipamentos);

            } else {
                // A sala precisa possuir pelo menos um dos equipamentos solicitados
                $sql .= " AND $subconsultaEquipamentos > 0 ";
            }
        }

        // Salas semelhantes: primeiro as que possuem mais equipamentos solicitados
        if ($modo === 'semelhante') {
            $sql .= " ORDER BY equipamentos_compativeis DESC, s.nome ASC";
        } else {
            $sql .= " ORDER BY s.nome ASC";
        }

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($parametros);

        $salas = $stmt->fetchAll();

        // Busca os equipamentos completos de cada sala
        foreach ($salas as &$sala) {
            $sala['equipamentos'] = $this->listarEquipamentosDaSala(
                $sala['id_sala']
            );
        }

        return $salas;
    }

    // =====================================================
    // EQUIPAMENTOS DE UMA SALA
    // =====================================================

    public function listarEquipamentosDaSala($idSala)
    {
        $sql = "
            SELECT
                e.id_equipamento,
                e.nome,
                se.quantidade

            FROM sala_equipamentos se

            INNER JOIN equipamentos e
                ON e.id_equipamento = se.id_equipamento

            WHERE se.id_sala = :id_sala

            ORDER BY e.nome
        ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id_sala' => $idSala]);

        return $stmt->fetchAll();
    }

    // =====================================================
    // LISTAGENS PARA OS FILTROS DA PESQUISA
    // =====================================================

    public function listarTiposSala()
    {
        $sql = "SELECT * FROM tipos_sala ORDER BY nome";

        return $this->pdo->query($sql)->fetchAll();
    }

    public function listarEquipamentos()
    {
        $sql = "SELECT * FROM equipamentos ORDER BY nome";

        return $this->pdo->query($sql)->fetchAll();
    }

    public function listarPredios()
    {
        $sql = "
            SELECT DISTINCT predio
            FROM salas
            WHERE ativa = 1
            AND predio IS NOT NULL
            AND predio <> ''
            ORDER BY predio
        ";

        return $this->pdo->query($sql)->fetchAll();
    }

    public function listarAndares()
    {
        $sql = "
            SELECT DISTINCT andar
            FROM salas
            WHERE ativa = 1
            AND andar IS NOT NULL
            AND andar <> ''
            ORDER BY andar
        ";

        return $this->pdo->query($sql)->fetchAll();
    }

    // =====================================================
    // CADASTRO DE RESERVA
    // =====================================================

    public function criar(
        $idSala,
        $data,
        $horaInicio,
        $horaFim,
        $finalidade
    ) {
        $this->validarPeriodo($data, $horaInicio, $horaFim);

        if (trim($finalidade) === '') {
            throw new InvalidArgumentException(
                'A finalidade da reserva é obrigatória.'
            );
        }

        $this->pdo->beginTransaction();

        try {
            // Bloqueia temporariamente a sala durante a validação
            $sql = "
                SELECT id_sala
                FROM salas
                WHERE id_sala = :id
                AND ativa = 1
                FOR UPDATE
            ";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':id' => $idSala]);

            if (!$stmt->fetch()) {
                throw new Exception(
                    'Sala não encontrada ou inativa.'
                );
            }

            // Verifica se o horário continua disponível
            if ($this->existeConflito(
                $idSala,
                $data,
                $horaInicio,
                $horaFim
            )) {
                throw new Exception(
                    'A sala já possui uma reserva nesse horário.'
                );
            }

            // Insere a reserva
            $sql = "
                INSERT INTO reservas (
                    id_sala,
                    data_reserva,
                    hora_inicio,
                    hora_fim,
                    finalidade
                )
                VALUES (
                    :id_sala,
                    :data,
                    :hora_inicio,
                    :hora_fim,
                    :finalidade
                )
            ";

            $stmt = $this->pdo->prepare($sql);

            $stmt->execute([
                ':id_sala' => $idSala,
                ':data' => $data,
                ':hora_inicio' => $horaInicio,
                ':hora_fim' => $horaFim,
                ':finalidade' => trim($finalidade)
            ]);

            $this->pdo->commit();

            return true;

        } catch (Throwable $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }


    // =====================================================
    // ATUALIZAR RESERVA
    // =====================================================

    public function atualizar(
        $idReserva,
        $idSala,
        $data,
        $horaInicio,
        $horaFim,
        $finalidade
    ) {
        // Valida a data e os horários
        $this->validarPeriodo($data, $horaInicio, $horaFim);

        if (trim($finalidade) === '') {
            throw new InvalidArgumentException(
                'A finalidade da reserva é obrigatória.'
            );
        }

        $this->pdo->beginTransaction();

        try {
            // Verifica se a reserva existe
            $sql = "
                SELECT id_reserva
                FROM reservas
                WHERE id_reserva = :id
            ";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':id' => $idReserva]);

            if (!$stmt->fetch()) {
                throw new Exception('Reserva não encontrada.');
            }

            // Verifica se a sala escolhida existe e está ativa
            $sql = "
                SELECT id_sala
                FROM salas
                WHERE id_sala = :id
                AND ativa = 1
                FOR UPDATE
            ";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':id' => $idSala]);

            if (!$stmt->fetch()) {
                throw new Exception(
                    'Sala não encontrada ou inativa.'
                );
            }

            // Verifica conflitos, ignorando a própria reserva
            if ($this->existeConflito(
                $idSala,
                $data,
                $horaInicio,
                $horaFim,
                $idReserva
            )) {
                throw new Exception(
                    'A sala já possui outra reserva nesse horário.'
                );
            }

            // Atualiza os dados da reserva
            $sql = "
                UPDATE reservas
                SET
                    id_sala = :id_sala,
                    data_reserva = :data,
                    hora_inicio = :hora_inicio,
                    hora_fim = :hora_fim,
                    finalidade = :finalidade
                WHERE id_reserva = :id_reserva
            ";

            $stmt = $this->pdo->prepare($sql);

            $stmt->execute([
                ':id_sala' => $idSala,
                ':data' => $data,
                ':hora_inicio' => $horaInicio,
                ':hora_fim' => $horaFim,
                ':finalidade' => trim($finalidade),
                ':id_reserva' => $idReserva
            ]);

            $this->pdo->commit();

            return true;

        } catch (Throwable $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }


    // =====================================================
    // CANCELAR RESERVA
    // =====================================================

    public function cancelar($idReserva)
    {
        // Verifica se a reserva existe
        $reserva = $this->buscarPorId($idReserva);

        if (!$reserva) {
            throw new Exception('Reserva não encontrada.');
        }

        // Impede cancelar uma reserva que já foi cancelada
        if ($reserva['status'] === 'cancelada') {
            throw new Exception('Esta reserva já está cancelada.');
        }

        // Altera o status sem excluir o registro
        $sql = "
            UPDATE reservas
            SET status = 'cancelada'
            WHERE id_reserva = :id
            AND status = 'confirmada'
        ";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':id' => $idReserva
        ]);
    }



    // =====================================================
    // LISTAR SALAS ATIVAS PARA EDIÇÃO
    // =====================================================

    public function listarSalasAtivas()
    {
        $sql = "
            SELECT
                s.id_sala,
                s.nome,
                s.predio,
                s.andar,
                ts.nome AS tipo_sala

            FROM salas s

            INNER JOIN tipos_sala ts
                ON ts.id_tipo = s.id_tipo

            WHERE s.ativa = 1

            ORDER BY s.nome
        ";

        return $this->pdo->query($sql)->fetchAll();
    }


    // =====================================================
    // VERIFICAÇÃO DE CONFLITOS
    // =====================================================

    public function existeConflito(
        $idSala,
        $data,
        $horaInicio,
        $horaFim,
        $idReservaIgnorada = null
    ) {
        $sql = "
            SELECT COUNT(*)
            FROM reservas
            WHERE id_sala = :id_sala
            AND data_reserva = :data
            AND status = 'confirmada'
            AND hora_inicio < :hora_fim
            AND hora_fim > :hora_inicio
        ";

        $parametros = [
            ':id_sala' => $idSala,
            ':data' => $data,
            ':hora_inicio' => $horaInicio,
            ':hora_fim' => $horaFim
        ];

        if ($idReservaIgnorada !== null) {
            $sql .= " AND id_reserva <> :id_reserva ";
            $parametros[':id_reserva'] = $idReservaIgnorada;
        }

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($parametros);

        return $stmt->fetchColumn() > 0;
    }

    // =====================================================
    // LISTAGEM DE RESERVAS
    // =====================================================

    public function listar()
    {
        $sql = "
            SELECT
                r.*,
                s.nome AS sala,
                s.predio,
                s.andar,
                ts.nome AS tipo_sala

            FROM reservas r

            INNER JOIN salas s
                ON s.id_sala = r.id_sala

            INNER JOIN tipos_sala ts
                ON ts.id_tipo = s.id_tipo

            ORDER BY
                r.data_reserva DESC,
                r.hora_inicio DESC
        ";

        return $this->pdo->query($sql)->fetchAll();
    }

    public function buscarPorId($id)
    {
        $sql = "
            SELECT *
            FROM reservas
            WHERE id_reserva = :id
        ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id' => $id]);

        return $stmt->fetch();
    }

    // =====================================================
    // VALIDAÇÃO DE DATA E HORÁRIOS
    // =====================================================

    private function validarPeriodo($data, $horaInicio, $horaFim)
    {
        $dataValida = DateTime::createFromFormat('!Y-m-d', $data);

        if (
            !$dataValida ||
            $dataValida->format('Y-m-d') !== $data
        ) {
            throw new InvalidArgumentException(
                'Data da reserva inválida.'
            );
        }

        $inicioValido = preg_match(
            '/^(?:[01]\d|2[0-3]):[0-5]\d(?::[0-5]\d)?$/',
            $horaInicio
        );

        $fimValido = preg_match(
            '/^(?:[01]\d|2[0-3]):[0-5]\d(?::[0-5]\d)?$/',
            $horaFim
        );

        if (!$inicioValido || !$fimValido) {
            throw new InvalidArgumentException(
                'Horário inválido.'
            );
        }

        // A comparação funciona porque os horários estão em formato HH:MM
        if ($horaFim <= $horaInicio) {
            throw new InvalidArgumentException(
                'O horário de término deve ser posterior ao início.'
            );
        }
    }
}
