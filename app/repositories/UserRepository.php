<?php
class UserRepository {
    private PDO $pdo;
    public function __construct(PDO $pdo) { $this->pdo = $pdo; }

    public function find(int $id) {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE id = ? AND deleted_at IS NULL");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    public function findForAdmin(int $id) {
        $stmt = $this->pdo->prepare("
            SELECT id, name, phone, email, role, created_at, updated_at
            FROM users WHERE id = ? AND deleted_at IS NULL
        ");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    public function findProfile(int $id): array {
        $stmt = $this->pdo->prepare("
            SELECT id, name, phone, email, role
            FROM users WHERE id = ? AND deleted_at IS NULL
        ");
        $stmt->execute([$id]);
        return $stmt->fetch() ?: [];
    }
    public function findPasswordHash(int $id): ?string {
        $stmt = $this->pdo->prepare("SELECT password FROM users WHERE id = ? AND deleted_at IS NULL");
        $stmt->execute([$id]);
        $hash = $stmt->fetchColumn();
        return $hash === false ? null : (string) $hash;
    }
    public function findByEmail(string $email) {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE email = ? AND deleted_at IS NULL");
        $stmt->execute([$email]);
        return $stmt->fetch();
    }
    public function emailExists(string $email): bool {
        $stmt = $this->pdo->prepare("SELECT 1 FROM users WHERE email = ?");
        $stmt->execute([$email]);
        return (bool)$stmt->fetchColumn();
    }
    public function emailExistsForOtherUser(string $email, int $userId): bool {
        $stmt = $this->pdo->prepare("SELECT 1 FROM users WHERE email = ? AND id <> ? AND deleted_at IS NULL");
        $stmt->execute([$email, $userId]);
        return (bool) $stmt->fetchColumn();
    }
    public function create(string $name, string $email, string $passwordHash, string $role, ?string $phone = null): int {
        $stmt = $this->pdo->prepare("INSERT INTO users (name, phone, email, password, role) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$name, $phone, $email, $passwordHash, $role]);
        return (int)$this->pdo->lastInsertId();
    }
    public function updateProfile(int $id, string $name, string $email, ?string $phone): void {
        $stmt = $this->pdo->prepare("
            UPDATE users
            SET name = ?, email = ?, phone = ?, updated_at = CURRENT_TIMESTAMP
            WHERE id = ? AND deleted_at IS NULL
        ");
        $stmt->execute([$name, $email, $phone, $id]);
    }
    public function updatePassword(int $id, string $passwordHash): void {
        $stmt = $this->pdo->prepare("
            UPDATE users SET password = ?, updated_at = CURRENT_TIMESTAMP
            WHERE id = ? AND deleted_at IS NULL
        ");
        $stmt->execute([$passwordHash, $id]);
    }
    public function allByRole(?string $role = null): array {
        if ($role !== null) {
            $stmt = $this->pdo->prepare("SELECT id, name, phone, email, role, created_at FROM users WHERE role = ? AND deleted_at IS NULL ORDER BY name");
            $stmt->execute([$role]);
        } else {
            $stmt = $this->pdo->query("SELECT id, name, phone, email, role, created_at FROM users WHERE deleted_at IS NULL ORDER BY role, name");
        }
        return $stmt->fetchAll();
    }
    public function countByRole(?string $role = null): int {
        if ($role !== null) {
            $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM users WHERE role = ? AND deleted_at IS NULL");
            $stmt->execute([$role]);
            return (int) $stmt->fetchColumn();
        }
        return (int) $this->pdo->query("SELECT COUNT(*) FROM users WHERE deleted_at IS NULL")->fetchColumn();
    }
    public function pageByRole(?string $role, int $limit, int $offset): array {
        if ($role !== null) {
            $stmt = $this->pdo->prepare("
                SELECT id, name, phone, email, role, created_at
                FROM users WHERE role = ? AND deleted_at IS NULL
                ORDER BY name LIMIT ? OFFSET ?
            ");
            $stmt->bindValue(1, $role);
            $stmt->bindValue(2, $limit, PDO::PARAM_INT);
            $stmt->bindValue(3, $offset, PDO::PARAM_INT);
        } else {
            $stmt = $this->pdo->prepare("
                SELECT id, name, phone, email, role, created_at
                FROM users WHERE deleted_at IS NULL
                ORDER BY role, name LIMIT ? OFFSET ?
            ");
            $stmt->bindValue(1, $limit, PDO::PARAM_INT);
            $stmt->bindValue(2, $offset, PDO::PARAM_INT);
        }
        $stmt->execute();
        return $stmt->fetchAll();
    }
    public function updateRole(int $id, string $role): void {
        $stmt = $this->pdo->prepare("UPDATE users SET role = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ? AND deleted_at IS NULL");
        $stmt->execute([$role, $id]);
    }
    public function deactivate(int $id): void {
        $stmt = $this->pdo->prepare("UPDATE users SET deleted_at = CURRENT_TIMESTAMP, updated_at = CURRENT_TIMESTAMP WHERE id = ?");
        $stmt->execute([$id]);
    }
}
