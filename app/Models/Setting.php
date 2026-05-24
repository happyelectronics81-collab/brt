<?php

namespace App\Models;

use App\Core\DB;

class Setting
{
    public function all(): array
    {
        $out = [];
        foreach (DB::fetchAll('SELECT key_name, value FROM settings') as $row) {
            $out[$row['key_name']] = $row['value'];
        }
        return $out;
    }

    public function set(string $key, ?string $value): void
    {
        $exists = DB::fetch('SELECT id FROM settings WHERE key_name = :k', ['k' => $key]);
        if ($exists) {
            DB::run('UPDATE settings SET value = :v WHERE key_name = :k', ['v' => $value, 'k' => $key]);
        } else {
            DB::run('INSERT INTO settings (key_name, value) VALUES (:k, :v)', ['k' => $key, 'v' => $value]);
        }
    }
}
