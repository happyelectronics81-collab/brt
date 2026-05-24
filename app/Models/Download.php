<?php

namespace App\Models;

use App\Core\DB;
use App\Core\Model;

class Download extends Model
{
    protected string $table = 'downloads';

    public function recordForOrder(int $orderId, int $userId, array $productIds): void
    {
        foreach ($productIds as $pid) {
            DB::run(
                'INSERT INTO downloads (user_id, order_id, product_id) VALUES (:u,:o,:p)',
                ['u' => $userId, 'o' => $orderId, 'p' => (int) $pid]
            );
        }
    }

    public function increment(int $downloadId): void
    {
        DB::run('UPDATE downloads SET download_count = download_count + 1 WHERE id = :i', ['i' => $downloadId]);
    }

    public function findForUserAndProduct(int $userId, int $productId): ?array
    {
        return DB::fetch(
            'SELECT d.* FROM downloads d JOIN orders o ON o.id = d.order_id
             WHERE d.user_id = :u AND d.product_id = :p AND o.status = :s
             ORDER BY d.id DESC LIMIT 1',
            ['u' => $userId, 'p' => $productId, 's' => 'paid']
        );
    }
}
