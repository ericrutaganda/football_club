<?php
declare(strict_types=1);
class User {
    private ?array $columns = null;

    public function findByLogin(string $identifier): ?array {
        $s = Database::connection()->prepare("SELECT * FROM users WHERE (username = ? OR email = ?) AND status = 'active' ORDER BY CASE WHEN username = ? THEN 0 ELSE 1 END LIMIT 1");
        $s->execute([$identifier, $identifier, $identifier]);
        $user = $s->fetch();
        return $user ? $this->normalize($user) : null;
    }
    public function allAccounts(string $search = ''): array {
        $idColumn = $this->idColumn();
        $sql = "SELECT {$idColumn} AS id, username, email, position, role, status, created_at FROM users";
        $params = [];
        if ($search !== '') {
            $sql .= ' WHERE username LIKE ? OR email LIKE ?';
            $params = ['%' . $search . '%', '%' . $search . '%'];
        }
        $sql .= ' ORDER BY username';
        $statement = Database::connection()->prepare($sql);
        $statement->execute($params);
        return array_map(function (array $user): array {
            return $this->normalize($user);
        }, $statement->fetchAll());
    }
    public function find(int $id): ?array {
        $idColumn = $this->idColumn();
        $statement = Database::connection()->prepare("SELECT {$idColumn} AS id, username, email, position, role, status, created_at FROM users WHERE {$idColumn} = ? AND role = 'staff' LIMIT 1");
        $statement->execute([$id]);
        return $statement->fetch() ?: null;
    }
    public function isActive(int $id): bool {
        $idColumn = $this->idColumn();
        $statement = Database::connection()->prepare("SELECT status FROM users WHERE {$idColumn} = ? LIMIT 1");
        $statement->execute([$id]);
        return $statement->fetchColumn() === 'active';
    }
    public function usernameOrEmailExists(string $username, string $email, ?int $exceptId = null): bool {
        $idColumn = $this->idColumn();
        $sql = "SELECT COUNT(*) FROM users WHERE (username = ? OR email = ?)";
        $params = [$username, $email];
        if ($exceptId !== null) {
            $sql .= " AND {$idColumn} <> ?";
            $params[] = $exceptId;
        }
        $statement = Database::connection()->prepare($sql);
        $statement->execute($params);
        return (int)$statement->fetchColumn() > 0;
    }
    public function saveStaff(string $username, string $email, string $position, ?string $password, string $status, ?int $id = null): void {
        $db = Database::connection();
        $idColumn = $this->idColumn();
        $passwordColumns = [];
        if ($this->hasColumn('password')) $passwordColumns[] = 'password';
        if ($this->hasColumn('password_hash')) $passwordColumns[] = 'password_hash';
        $hash = password_hash((string)$password, PASSWORD_DEFAULT);
        if ($id === null) {
            $columns = array_merge(['username', 'email', 'position'], $passwordColumns, ['role', 'status']);
            $values = array_merge([$username, $email, $position], array_fill(0, count($passwordColumns), $hash), ['staff', $status]);
            $statement = $db->prepare('INSERT INTO users (' . implode(', ', $columns) . ') VALUES (' . implode(', ', array_fill(0, count($values), '?')) . ')');
            $statement->execute($values);
            return;
        }
        if ($password !== null) {
            $assignments = array_map(function (string $column): string {
                return $column . ' = ?';
            }, $passwordColumns);
            $statement = $db->prepare("UPDATE users SET username = ?, email = ?, position = ?, " . implode(', ', $assignments) . ", status = ? WHERE {$idColumn} = ? AND role = 'staff'");
            $statement->execute(array_merge([$username, $email, $position], array_fill(0, count($passwordColumns), $hash), [$status, $id]));
        } else {
            $statement = $db->prepare("UPDATE users SET username = ?, email = ?, position = ?, status = ? WHERE {$idColumn} = ? AND role = 'staff'");
            $statement->execute([$username, $email, $position, $status, $id]);
        }
    }
    public function deactivateStaff(int $id): bool {
        $idColumn = $this->idColumn();
        $statement = Database::connection()->prepare("UPDATE users SET status = 'inactive' WHERE {$idColumn} = ? AND role = 'staff' AND status = 'active'");
        $statement->execute([$id]);
        return $statement->rowCount() === 1;
    }
    public function passwordHashById(int $id): ?string {
        $idColumn = $this->idColumn();
        $s = Database::connection()->prepare("SELECT * FROM users WHERE {$idColumn} = ? AND status = 'active' LIMIT 1");
        $s->execute([$id]);
        $user = $s->fetch();
        $normalized = $user ? $this->normalize($user) : [];
        $hash = $normalized['password'] ?? $normalized['password_hash'] ?? null;
        return is_string($hash) && $hash !== '' ? $hash : null;
    }
    public function updatePassword(int $id, string $password): bool {
        $idColumn = $this->idColumn();
        $passwordColumns = [];
        if ($this->hasColumn('password')) $passwordColumns[] = 'password';
        if ($this->hasColumn('password_hash')) $passwordColumns[] = 'password_hash';
        $assignments = array_map(function (string $column): string {
            return $column . ' = ?';
        }, $passwordColumns);
        $s = Database::connection()->prepare("UPDATE users SET " . implode(', ', $assignments) . " WHERE {$idColumn} = ?");
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $s->execute(array_merge(array_fill(0, count($passwordColumns), $hash), [$id]));
        return $s->rowCount() === 1;
    }
    public function create(string $username, string $email, string $password): void {
        $this->saveStaff($username, $email, 'Staff Member', $password, 'active');
    }

    private function idColumn(): string {
        return $this->hasColumn('id') ? 'id' : 'user_id';
    }

    private function normalize(array $user): array {
        if (!isset($user['id']) && isset($user['user_id'])) $user['id'] = $user['user_id'];
        if ((!isset($user['password']) || $user['password'] === '') && isset($user['password_hash'])) $user['password'] = $user['password_hash'];
        return $user;
    }

    private function hasColumn(string $column): bool {
        if ($this->columns === null) {
            $this->columns = Database::connection()->query('SHOW COLUMNS FROM users')->fetchAll(PDO::FETCH_COLUMN);
        }
        return in_array($column, $this->columns, true);
    }
}
