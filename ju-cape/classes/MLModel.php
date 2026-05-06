<?php
// classes/MLModel.php
require_once __DIR__ . '/Database.php';

class MLModel {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    // Fetch raw data from DB and normalize it for ML use
    public function preprocessData(): array {
        $stmt = $this->db->query(
            "SELECT
                c.id                                        AS customer_id,
                c.name                                      AS customer_name,
                COUNT(o.id)                                 AS total_orders,
                COALESCE(SUM(o.total_price), 0)             AS total_spent,
                SUM(o.status = 'completed')                 AS completed_orders,
                SUM(o.status = 'cancelled')                 AS cancelled_orders,
                COUNT(DISTINCT o.menu_item_id)              AS distinct_items,
                DATEDIFF(NOW(), MAX(o.created_at))          AS days_since_last_order
             FROM customers c
             LEFT JOIN orders o ON c.id = o.customer_id
             GROUP BY c.id, c.name
             ORDER BY total_orders DESC"
        );
        return $stmt->fetchAll();
    }

    // FEATURE 1: Classify customers by buying behavior
    public function classifyCustomers(): array {
        $data = $this->preprocessData();
        $results = [];

        foreach ($data as $row) {
            $orders = (int)   $row['total_orders'];
            $days   = (int)  ($row['days_since_last_order'] ?? 9999);
            $spent  = (float) $row['total_spent'];

            if ($orders === 0) {
                $label = 'New Customer'; $confidence = 95; $color = 'info'; $icon = 'bi-person-plus';
            } elseif ($orders >= 5 && $days <= 30) {
                $label = 'Frequent Buyer'; $confidence = min(99, 60 + ($orders * 4)); $color = 'success'; $icon = 'bi-star-fill';
            } elseif ($days > 90) {
                $label = 'Inactive'; $confidence = min(98, 50 + intdiv($days, 10)); $color = 'danger'; $icon = 'bi-person-dash';
            } else {
                $label = 'Occasional Buyer'; $confidence = 70; $color = 'warning'; $icon = 'bi-person';
            }

            $results[] = [
                'customer_id'   => $row['customer_id'],
                'customer_name' => $row['customer_name'],
                'total_orders'  => $orders,
                'total_spent'   => $spent,
                'days_since'    => $days === 9999 ? 'N/A' : $days,
                'label'         => $label,
                'confidence'    => (int) $confidence,
                'color'         => $color,
                'icon'          => $icon,
            ];
        }
        return $results;
    }

    // FEATURE 2: Predict if a customer will order again
    public function predict(): array {
        $data = $this->preprocessData();
        $results = [];

        foreach ($data as $row) {
            $orders    = (int)   $row['total_orders'];
            $days      = (int)  ($row['days_since_last_order'] ?? 365);
            $completed = (int)   $row['completed_orders'];
            $distinct  = (int)   $row['distinct_items'];

            // Weighted scoring (logistic-style)
            $f1 = min(1, $orders / 10);
            $f2 = max(0, 1 - ($days / 90));
            $f3 = $orders > 0 ? ($completed / $orders) : 0;
            $f4 = min(1, $distinct / 5);

            $probability = round(min(99, max(1, (0.35*$f1 + 0.30*$f2 + 0.25*$f3 + 0.10*$f4) * 100)));

            if ($probability >= 70)     { $verdict = 'Very Likely'; $color = 'success'; }
            elseif ($probability >= 40) { $verdict = 'Possible';    $color = 'warning'; }
            else                        { $verdict = 'Unlikely';    $color = 'danger';  }

            $results[] = [
                'customer_id'   => $row['customer_id'],
                'customer_name' => $row['customer_name'],
                'total_orders'  => $orders,
                'days_since'    => $days >= 365 ? 'Never' : $days,
                'probability'   => $probability,
                'verdict'       => $verdict,
                'color'         => $color,
            ];
        }

        usort($results, fn($a, $b) => $b['probability'] - $a['probability']);
        return $results;
    }

    // FEATURE 3: K-Means Clustering (High / Mid / Low Value)
    public function trainModel(): array {
        $data = $this->preprocessData();
        if (empty($data)) return [];

        $maxSpent  = max(array_column($data, 'total_spent'))  ?: 1;
        $maxOrders = max(array_column($data, 'total_orders')) ?: 1;

        $points = [];
        foreach ($data as $row) {
            $points[] = [
                'customer_id'   => $row['customer_id'],
                'customer_name' => $row['customer_name'],
                'total_spent'   => (float) $row['total_spent'],
                'total_orders'  => (int)   $row['total_orders'],
                'x' => (float) $row['total_spent']  / $maxSpent,
                'y' => (int)   $row['total_orders'] / $maxOrders,
            ];
        }

        $centroids = [
            ['x' => 0.8, 'y' => 0.8],
            ['x' => 0.4, 'y' => 0.4],
            ['x' => 0.1, 'y' => 0.1],
        ];
        $labels = [0 => 'High Value', 1 => 'Mid Value', 2 => 'Low Value'];
        $colors = [0 => 'success',    1 => 'warning',   2 => 'secondary'];
        $icons  = [0 => 'bi-gem',     1 => 'bi-award',  2 => 'bi-person-check'];

        $assignments = array_fill(0, count($points), 0);
        for ($iter = 0; $iter < 50; $iter++) {
            $newAssignments = [];
            foreach ($points as $i => $pt) {
                $best = 0; $bestDist = PHP_FLOAT_MAX;
                foreach ($centroids as $k => $c) {
                    $dist = sqrt(($pt['x'] - $c['x']) ** 2 + ($pt['y'] - $c['y']) ** 2);
                    if ($dist < $bestDist) { $bestDist = $dist; $best = $k; }
                }
                $newAssignments[$i] = $best;
            }
            $sums = [[0,0,0],[0,0,0],[0,0,0]]; $counts = [0,0,0];
            foreach ($points as $i => $pt) {
                $k = $newAssignments[$i];
                $sums[$k][0] += $pt['x']; $sums[$k][1] += $pt['y']; $counts[$k]++;
            }
            foreach ($centroids as $k => &$c) {
                if ($counts[$k] > 0) { $c['x'] = $sums[$k][0]/$counts[$k]; $c['y'] = $sums[$k][1]/$counts[$k]; }
            }
            if ($newAssignments === $assignments) break;
            $assignments = $newAssignments;
        }

        $result = [];
        foreach ($points as $i => $pt) {
            $cluster = $assignments[$i];
            $result[] = [
                'customer_id'   => $pt['customer_id'],
                'customer_name' => $pt['customer_name'],
                'total_spent'   => $pt['total_spent'],
                'total_orders'  => $pt['total_orders'],
                'cluster_label' => $labels[$cluster],
                'color'         => $colors[$cluster],
                'icon'          => $icons[$cluster],
            ];
        }
        usort($result, fn($a, $b) => $b['total_spent'] - $a['total_spent']);
        return $result;
    }

    // FEATURE 4: Product Recommendations per customer
    public function getRecommendations(): array {
        $stmt = $this->db->query(
            "SELECT m.id, m.name, m.category, m.price, COUNT(o.id) AS order_count
             FROM menu_items m
             LEFT JOIN orders o ON m.id = o.menu_item_id
             WHERE m.is_available = 1
             GROUP BY m.id, m.name, m.category, m.price
             ORDER BY order_count DESC"
        );
        $globalItems = $stmt->fetchAll();

        $stmt = $this->db->query(
            "SELECT c.id AS customer_id, c.name AS customer_name,
                    GROUP_CONCAT(DISTINCT o.menu_item_id) AS ordered_item_ids,
                    (SELECT m2.category FROM orders o2
                     JOIN menu_items m2 ON o2.menu_item_id = m2.id
                     WHERE o2.customer_id = c.id AND o2.status='completed'
                     GROUP BY m2.category ORDER BY COUNT(*) DESC LIMIT 1) AS fav_category
             FROM customers c
             LEFT JOIN orders o ON c.id = o.customer_id
             GROUP BY c.id, c.name"
        );
        $customers = $stmt->fetchAll();

        $results = [];
        foreach ($customers as $cust) {
            $orderedIds = $cust['ordered_item_ids']
                ? array_map('intval', explode(',', $cust['ordered_item_ids'])) : [];
            $favCat = $cust['fav_category'];

            $candidates = array_values(array_filter($globalItems,
                fn($item) => !in_array((int)$item['id'], $orderedIds)
            ));

            usort($candidates, function($a, $b) use ($favCat) {
                $aFav = $a['category'] === $favCat ? 1 : 0;
                $bFav = $b['category'] === $favCat ? 1 : 0;
                if ($aFav !== $bFav) return $bFav - $aFav;
                return $b['order_count'] - $a['order_count'];
            });

            $results[] = [
                'customer_id'     => $cust['customer_id'],
                'customer_name'   => $cust['customer_name'],
                'fav_category'    => $favCat ?? 'N/A',
                'recommendations' => array_slice($candidates, 0, 3),
            ];
        }
        return $results;
    }

    // FEATURE 5: Staff Performance Insight
    public function staffPerformance(): array {
        $stmt = $this->db->query(
            "SELECT u.id, u.full_name, u.username, u.role,
                    COUNT(o.id)                              AS total_orders_handled,
                    SUM(o.status = 'completed')              AS completed,
                    SUM(o.status = 'cancelled')              AS cancelled,
                    COALESCE(SUM(CASE WHEN o.status='completed' THEN o.total_price END),0) AS revenue_generated,
                    MAX(o.created_at)                        AS last_activity
             FROM users u
             LEFT JOIN orders o ON u.id = o.created_by
             GROUP BY u.id, u.full_name, u.username, u.role
             ORDER BY total_orders_handled DESC"
        );
        $rows = $stmt->fetchAll();

        foreach ($rows as &$row) {
            $total = (int) $row['total_orders_handled'];
            $done  = (int) $row['completed'];
            $row['completion_rate'] = $total > 0 ? round(($done / $total) * 100) : 0;

            if ($total >= 5 && $row['completion_rate'] >= 80)     { $row['badge'] = 'Top Performer'; $row['badge_color'] = 'success'; }
            elseif ($total >= 2 || $row['completion_rate'] >= 50) { $row['badge'] = 'Active Staff';  $row['badge_color'] = 'primary'; }
            else                                                   { $row['badge'] = 'Low Activity'; $row['badge_color'] = 'secondary'; }
        }
        return $rows;
    }

    // Helper: Top N customers by spending
    public function topCustomers(int $limit = 3): array {
        $stmt = $this->db->prepare(
            "SELECT c.id, c.name,
                    COUNT(o.id) AS total_orders,
                    COALESCE(SUM(CASE WHEN o.status='completed' THEN o.total_price END),0) AS total_spent
             FROM customers c
             LEFT JOIN orders o ON c.id = o.customer_id
             GROUP BY c.id, c.name
             ORDER BY total_spent DESC LIMIT :lim"
        );
        $stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}