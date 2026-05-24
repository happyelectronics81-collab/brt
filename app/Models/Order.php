<?php

namespace App\Models;

use App\Core\DB;
use App\Core\Model;

class Order extends Model
{
    protected string $table = 'orders';

    public function generateOrderNumber(): string
    {
        return 'OH-' . strtoupper(bin2hex(random_bytes(4)));
    }

    public function items(int $orderId): array
    {
        return DB::fetchAll('SELECT * FROM order_items WHERE order_id = :o', ['o' => $orderId]);
    }

    public function userOrders(int $userId): array
    {
        return DB::fetchAll('SELECT * FROM orders WHERE user_id = :u ORDER BY created_at DESC', ['u' => $userId]);
    }

    public function findForUser(int $orderId, int $userId): ?array
    {
        return DB::fetch('SELECT * FROM orders WHERE id = :i AND user_id = :u', ['i' => $orderId, 'u' => $userId]);
    }

    public function listAdmin(): array
    {
        return DB::fetchAll(
            'SELECT o.*, u.email AS user_email, u.name AS user_name
             FROM orders o JOIN users u ON u.id = o.user_id
             ORDER BY o.created_at DESC'
        );
    }

    public function totalRevenue(): float
    {
        $row = DB::fetch("SELECT COALESCE(SUM(total),0) AS t FROM orders WHERE status='paid'");
        return (float) ($row['t'] ?? 0);
    }

    public function totalTax(): float
    {
        $row = DB::fetch("SELECT COALESCE(SUM(tax),0) AS t FROM orders WHERE status='paid'");
        return (float) ($row['t'] ?? 0);
    }

    public function dailySales(int $days = 14): array
    {
        $driver = DB::driver();
        if ($driver === 'sqlite') {
            $sql = "SELECT DATE(created_at) AS d, COALESCE(SUM(total),0) AS revenue, COUNT(*) AS orders
                    FROM orders WHERE status='paid' AND created_at >= DATE('now', '-{$days} days')
                    GROUP BY DATE(created_at) ORDER BY d ASC";
        } else {
            $sql = "SELECT DATE(created_at) AS d, COALESCE(SUM(total),0) AS revenue, COUNT(*) AS orders
                    FROM orders WHERE status='paid' AND created_at >= DATE_SUB(CURDATE(), INTERVAL {$days} DAY)
                    GROUP BY DATE(created_at) ORDER BY d ASC";
        }
        return DB::fetchAll($sql);
    }

    public function topProducts(int $limit = 5): array
    {
        return DB::fetchAll(
            "SELECT p.id, p.title, p.cover_image, SUM(oi.quantity) AS units, SUM(oi.quantity * oi.price) AS revenue
             FROM order_items oi
             JOIN orders o ON o.id = oi.order_id AND o.status = 'paid'
             JOIN products p ON p.id = oi.product_id
             GROUP BY p.id, p.title, p.cover_image
             ORDER BY revenue DESC LIMIT {$limit}"
        );
    }
}
