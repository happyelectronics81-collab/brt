<?php

namespace App\Models;

use App\Core\DB;
use App\Core\Model;

class Coupon extends Model
{
    protected string $table = 'coupons';

    public function findValid(string $code): ?array
    {
        $code = strtoupper(trim($code));
        $row = DB::fetch('SELECT * FROM coupons WHERE code = :c AND active = 1', ['c' => $code]);
        if (!$row) {
            return null;
        }
        if (!empty($row['expires_at']) && strtotime((string) $row['expires_at']) < time()) {
            return null;
        }
        if ($row['usage_limit'] !== null && (int) $row['used_count'] >= (int) $row['usage_limit']) {
            return null;
        }
        return $row;
    }

    public function incrementUse(int $id): void
    {
        DB::run('UPDATE coupons SET used_count = used_count + 1 WHERE id = :i', ['i' => $id]);
    }

    public function calcDiscount(array $coupon, float $subtotal): float
    {
        if ($coupon['type'] === 'percent') {
            return round($subtotal * ((float) $coupon['value']) / 100, 2);
        }
        return min((float) $coupon['value'], $subtotal);
    }
}
