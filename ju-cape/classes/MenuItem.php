<?php
// classes/MenuItem.php
require_once __DIR__ . '/Database.php';

class MenuItem {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getAll(): array {
        $stmt = $this->db->query("SELECT * FROM menu_items ORDER BY category, name");
        return $stmt->fetchAll();
    }

    public function getAvailable(): array {
        $stmt = $this->db->query("SELECT * FROM menu_items WHERE is_available=1 ORDER BY category, name");
        return $stmt->fetchAll();
    }

    public function findById(int $id): array|false {
        $stmt = $this->db->prepare("SELECT * FROM menu_items WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function create(string $name, string $category, float $price, string $description): bool {
        $stmt = $this->db->prepare(
            "INSERT INTO menu_items (name, category, price, description) VALUES (:n, :c, :p, :d)"
        );
        return $stmt->execute([':n' => $name, ':c' => $category, ':p' => $price, ':d' => $description]);
    }

    public function update(int $id, string $name, string $category, float $price, string $description, int $available): bool {
        $stmt = $this->db->prepare(
            "UPDATE menu_items SET name=:n, category=:c, price=:p, description=:d, is_available=:a WHERE id=:id"
        );
        return $stmt->execute([':n'=>$name,':c'=>$category,':p'=>$price,':d'=>$description,':a'=>$available,':id'=>$id]);
    }

    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM menu_items WHERE id=:id");
        return $stmt->execute([':id' => $id]);
    }

    public function count(): int {
        return (int) $this->db->query("SELECT COUNT(*) FROM menu_items WHERE is_available=1")->fetchColumn();
    }
}
