<?php
// classes/Customer.php
require_once __DIR__ . '/Database.php';

class Customer {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getAll(): array {
        $stmt = $this->db->query(
            "SELECT c.*, u.full_name AS created_by_name
             FROM customers c
             JOIN users u ON c.created_by = u.id
             ORDER BY c.created_at DESC"
        );
        return $stmt->fetchAll();
    }

    public function findById(int $id): array|false {
        $stmt = $this->db->prepare("SELECT * FROM customers WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function findByName(string $name): array|false {
        $stmt = $this->db->prepare("SELECT * FROM customers WHERE name = :name");
        $stmt->execute([':name' => $name]);
        return $stmt->fetch();
    }

    public function create(string $name, string $email, string $phone, int $createdBy): int|false {
        $stmt = $this->db->prepare(
            "INSERT INTO customers (name, email, phone, created_by) VALUES (:n, :e, :p, :cb)"
        );
        if ($stmt->execute([':n' => $name, ':e' => $email, ':p' => $phone, ':cb' => $createdBy])) {
            return (int) $this->db->lastInsertId();
        }
        return false;
    }

    public function update(int $id, string $name, string $email, string $phone): bool {
        $stmt = $this->db->prepare(
            "UPDATE customers SET name=:n, email=:e, phone=:p WHERE id=:id"
        );
        return $stmt->execute([':n' => $name, ':e' => $email, ':p' => $phone, ':id' => $id]);
    }

    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM customers WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    public function count(): int {
        return (int) $this->db->query("SELECT COUNT(*) FROM customers")->fetchColumn();
    }
}
