<?php
declare(strict_types=1);

final class Usuario
{
    public function __construct(private PDO $db) {}

    public function authenticate(string $email): ?array
    {
        $stmt = $this->db->prepare(
            "SELECT id, nome, email, senha, perfil, status FROM usuarios WHERE email = :email LIMIT 1"
        );
        $stmt->execute(['email' => $email]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function countAll(string $term = '', string $status = ''): int
    {
        [$where, $params] = $this->filters($term, $status);
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM usuarios {$where}");
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }

    public function paginate(string $term, string $status, int $limit, int $offset): array
    {
        [$where, $params] = $this->filters($term, $status);
        $sql = "SELECT id, nome, email, status, criado_em, atualizado_em
                FROM usuarios {$where}
                ORDER BY id DESC LIMIT :limite OFFSET :offset";
        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue(':' . $key, $value);
        }
        $stmt->bindValue(':limite', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    private function filters(string $term, string $status): array
    {
        $conditions = [];
        $params = [];
        if ($term !== '') {
            $conditions[] = '(nome LIKE :termo_nome OR email LIKE :termo_email)';
            $params['termo_nome'] = '%' . $term . '%';
            $params['termo_email'] = '%' . $term . '%';
        }
        if (in_array($status, ['ativo', 'inativo'], true)) {
            $conditions[] = 'status = :status';
            $params['status'] = $status;
        }
        return [$conditions ? 'WHERE ' . implode(' AND ', $conditions) : '', $params];
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT id, nome, email, perfil, status, criado_em, atualizado_em FROM usuarios WHERE id = :id'
        );
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO usuarios (nome, email, senha, perfil, status) VALUES (:nome, :email, :senha, :perfil, :status)'
        );
        $stmt->execute([
            'nome' => $data['nome'],
            'email' => $data['email'],
            'senha' => password_hash($data['senha'], PASSWORD_DEFAULT),
            'perfil' => $data['perfil'],
            'status' => $data['status'],
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): void
    {
        $sql = 'UPDATE usuarios SET nome = :nome, email = :email, perfil = :perfil, status = :status';
        $params = [
            'id' => $id,
            'nome' => $data['nome'],
            'email' => $data['email'],
            'perfil' => $data['perfil'],
            'status' => $data['status'],
        ];
        if ($data['senha'] !== '') {
            $sql .= ', senha = :senha';
            $params['senha'] = password_hash($data['senha'], PASSWORD_DEFAULT);
        }
        $sql .= ' WHERE id = :id';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
    }

    public function delete(int $id): void
    {
        $stmt = $this->db->prepare('DELETE FROM usuarios WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }

    public function dashboardStats(): array
    {
        return [
            'total' => (int) $this->db->query('SELECT COUNT(*) FROM usuarios')->fetchColumn(),
            'ativos' => (int) $this->db->query("SELECT COUNT(*) FROM usuarios WHERE status = 'ativo'")->fetchColumn(),
            'inativos' => (int) $this->db->query("SELECT COUNT(*) FROM usuarios WHERE status = 'inativo'")->fetchColumn(),
            'recentes' => (int) $this->db->query('SELECT COUNT(*) FROM usuarios WHERE criado_em >= DATE_SUB(NOW(), INTERVAL 30 DAY)')->fetchColumn(),
        ];
    }

    public function emailExists(string $email, ?int $ignoreId = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM usuarios WHERE email = :email';
        $params = ['email' => $email];
        if ($ignoreId !== null) {
            $sql .= ' AND id <> :id';
            $params['id'] = $ignoreId;
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn() > 0;
    }

    public function adminExists(): bool
    {
        return (int) $this->db->query("SELECT COUNT(*) FROM usuarios WHERE perfil = 'admin'")->fetchColumn() > 0;
    }

    public function createFirstAdmin(string $nome, string $email, string $senha): void
    {
        $stmt = $this->db->prepare(
            "INSERT INTO usuarios (nome, email, senha, perfil, status) VALUES (:nome, :email, :senha, 'admin', 'ativo')"
        );
        $stmt->execute([
            'nome' => $nome,
            'email' => $email,
            'senha' => password_hash($senha, PASSWORD_DEFAULT),
        ]);
    }

    public function log(?int $adminId, string $acao, string $descricao): void
    {
        $stmt = $this->db->prepare(
            'INSERT INTO historico_acoes (admin_id, acao, descricao) VALUES (:admin_id, :acao, :descricao)'
        );
        $stmt->execute(['admin_id' => $adminId, 'acao' => $acao, 'descricao' => $descricao]);
    }

    public function recentLogs(int $limit = 8): array
    {
        $stmt = $this->db->prepare(
            'SELECT h.acao, h.descricao, h.criado_em, u.nome AS admin_nome
             FROM historico_acoes h LEFT JOIN usuarios u ON u.id = h.admin_id
             ORDER BY h.id DESC LIMIT :limite'
        );
        $stmt->bindValue(':limite', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
