<?php
// classes/Order.php
require_once __DIR__ . '/Database.php';

class Order {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    /** JOIN query: orders + customers + menu_items + users */
    public function getAllWithDetails(): array {
        $stmt = $this->db->query(
            "SELECT o.id, o.quantity, o.total_price, o.status, o.notes, o.created_at,
                    c.name   AS customer_name, c.phone AS customer_phone,
                    m.name   AS menu_item_name, m.category, m.price AS unit_price,
                    u.full_name AS created_by_name, u.username AS created_by_user
             FROM orders o
             JOIN customers  c ON o.customer_id  = c.id
             JOIN menu_items m ON o.menu_item_id = m.id
             JOIN users      u ON o.created_by   = u.id
             ORDER BY o.created_at DESC"
        );
        return $stmt->fetchAll();
    }

    public function findById(int $id): array|false {
        $stmt = $this->db->prepare(
            "SELECT o.*, c.name AS customer_name, m.name AS menu_item_name, m.price AS unit_price
             FROM orders o
             JOIN customers c ON o.customer_id = c.id
             JOIN menu_items m ON o.menu_item_id = m.id
             WHERE o.id = :id"
        );
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function create(int $customerId, int $menuItemId, int $quantity, float $totalPrice, string $notes, int $createdBy): bool {
        $stmt = $this->db->prepare(
            "INSERT INTO orders (customer_id, menu_item_id, quantity, total_price, notes, created_by)
             VALUES (:ci, :mi, :q, :tp, :n, :cb)"
        );
        return $stmt->execute([
            ':ci' => $customerId, ':mi' => $menuItemId,
            ':q'  => $quantity,   ':tp' => $totalPrice,
            ':n'  => $notes,      ':cb' => $createdBy,
        ]);
    }

    public function updateStatus(int $id, string $status): bool {
        $stmt = $this->db->prepare("UPDATE orders SET status=:s WHERE id=:id");
        return $stmt->execute([':s' => $status, ':id' => $id]);
    }

    public function update(int $id, int $customerId, int $menuItemId, int $quantity, float $totalPrice, string $status, string $notes): bool {
        $stmt = $this->db->prepare(
            "UPDATE orders SET customer_id=:ci, menu_item_id=:mi, quantity=:q, total_price=:tp, status=:s, notes=:n WHERE id=:id"
        );
        return $stmt->execute([
            ':ci'=>$customerId,':mi'=>$menuItemId,':q'=>$quantity,
            ':tp'=>$totalPrice,':s'=>$status,':n'=>$notes,':id'=>$id
        ]);
    }

    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM orders WHERE id=:id");
        return $stmt->execute([':id' => $id]);
    }

    public function count(): int {
        return (int) $this->db->query("SELECT COUNT(*) FROM orders")->fetchColumn();
    }

    public function todayRevenue(): float {
        $val = $this->db->query(
            "SELECT COALESCE(SUM(total_price),0) FROM orders WHERE status='completed' AND DATE(created_at)=CURDATE()"
        )->fetchColumn();
        return (float) $val;
    }

    public function totalRevenue(): float {
        $val = $this->db->query(
            "SELECT COALESCE(SUM(total_price),0) FROM orders WHERE status='completed'"
        )->fetchColumn();
        return (float) $val;
    }

    public function recentOrders(int $limit = 5): array {
        $stmt = $this->db->prepare(
            "SELECT o.id, o.total_price, o.status, o.created_at,
                    c.name AS customer_name, m.name AS menu_item_name
             FROM orders o
             JOIN customers c ON o.customer_id = c.id
             JOIN menu_items m ON o.menu_item_id = m.id
             ORDER BY o.created_at DESC LIMIT :lim"
        );
        $stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function salesByCategory(): array {
        $stmt = $this->db->query(
            "SELECT m.category, COUNT(o.id) AS total_orders, SUM(o.total_price) AS total_sales
             FROM orders o
             JOIN menu_items m ON o.menu_item_id = m.id
             WHERE o.status='completed'
             GROUP BY m.category"
        );
        return $stmt->fetchAll();
    }
}
