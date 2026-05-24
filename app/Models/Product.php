<?php

namespace App\Models;

use App\Core\DB;
use App\Core\Model;

class Product extends Model
{
    protected string $table = 'products';

    /**
     * @return array{0: array<int,array<string,mixed>>, 1: int}
     */
    public function search(array $filters, int $page = 1, int $perPage = 12): array
    {
        $where = ['p.status = :status'];
        $params = ['status' => 'active'];

        if (!empty($filters['category'])) {
            $where[] = 'c.slug = :catslug';
            $params['catslug'] = $filters['category'];
        }
        if (!empty($filters['q'])) {
            $where[] = '(p.title LIKE :q OR p.short_desc LIKE :q OR p.description LIKE :q)';
            $params['q'] = '%' . $filters['q'] . '%';
        }
        if (!empty($filters['min_price'])) {
            $where[] = 'p.price >= :minp';
            $params['minp'] = (float) $filters['min_price'];
        }
        if (!empty($filters['max_price'])) {
            $where[] = 'p.price <= :maxp';
            $params['maxp'] = (float) $filters['max_price'];
        }

        $sortMap = [
            'popular'   => 'p.popularity DESC, p.id DESC',
            'newest'    => 'p.created_at DESC',
            'price_low' => 'p.price ASC',
            'price_high'=> 'p.price DESC',
        ];
        $sort = $sortMap[$filters['sort'] ?? 'popular'] ?? $sortMap['popular'];

        $base  = 'FROM products p LEFT JOIN categories c ON c.id = p.category_id WHERE ' . implode(' AND ', $where);
        $total = (int) (DB::fetch("SELECT COUNT(*) AS c {$base}", $params)['c'] ?? 0);

        $offset = ($page - 1) * $perPage;
        $sql = "SELECT p.*, c.name AS category_name, c.slug AS category_slug {$base} ORDER BY {$sort} LIMIT {$perPage} OFFSET {$offset}";
        $rows = DB::fetchAll($sql, $params);

        return [$rows, $total];
    }

    public function findBySlug(string $slug): ?array
    {
        return DB::fetch(
            'SELECT p.*, c.name AS category_name, c.slug AS category_slug
             FROM products p LEFT JOIN categories c ON c.id = p.category_id
             WHERE p.slug = :s',
            ['s' => $slug]
        );
    }

    public function featured(int $limit = 6): array
    {
        return DB::fetchAll(
            "SELECT p.*, c.name AS category_name, c.slug AS category_slug
             FROM products p LEFT JOIN categories c ON c.id = p.category_id
             WHERE p.status = 'active'
             ORDER BY p.popularity DESC, p.id DESC LIMIT {$limit}"
        );
    }

    public function related(int $productId, ?int $categoryId, int $limit = 4): array
    {
        if ($categoryId === null) {
            return DB::fetchAll(
                "SELECT * FROM products WHERE id != :id AND status='active' ORDER BY popularity DESC LIMIT {$limit}",
                ['id' => $productId]
            );
        }
        return DB::fetchAll(
            "SELECT * FROM products WHERE id != :id AND category_id = :c AND status='active' ORDER BY popularity DESC LIMIT {$limit}",
            ['id' => $productId, 'c' => $categoryId]
        );
    }

    public function findMany(array $ids): array
    {
        $ids = array_values(array_filter(array_map('intval', $ids)));
        if (empty($ids)) {
            return [];
        }
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $stmt = DB::pdo()->prepare("SELECT * FROM products WHERE id IN ({$placeholders})");
        $stmt->execute($ids);
        return $stmt->fetchAll();
    }

    public function listAdmin(): array
    {
        return DB::fetchAll(
            'SELECT p.*, c.name AS category_name FROM products p
             LEFT JOIN categories c ON c.id = p.category_id
             ORDER BY p.created_at DESC'
        );
    }
}
