<?php

namespace App\Core;

abstract class Model
{
    protected string $table = '';
    protected string $primaryKey = 'id';

    public function all(string $order = 'id ASC'): array
    {
        return DB::fetchAll("SELECT * FROM {$this->table} ORDER BY {$order}");
    }

    public function find(int|string $id): ?array
    {
        return DB::fetch("SELECT * FROM {$this->table} WHERE {$this->primaryKey} = :id", ['id' => $id]);
    }

    public function findBy(string $column, mixed $value): ?array
    {
        return DB::fetch("SELECT * FROM {$this->table} WHERE {$column} = :v", ['v' => $value]);
    }

    public function whereAll(string $column, mixed $value, string $order = 'id ASC'): array
    {
        return DB::fetchAll("SELECT * FROM {$this->table} WHERE {$column} = :v ORDER BY {$order}", ['v' => $value]);
    }

    public function insert(array $data): string
    {
        $cols = array_keys($data);
        $placeholders = array_map(fn($c) => ':' . $c, $cols);
        $sql = "INSERT INTO {$this->table} (" . implode(',', $cols) . ") VALUES (" . implode(',', $placeholders) . ")";
        DB::run($sql, $data);
        return DB::lastId();
    }

    public function update(int|string $id, array $data): void
    {
        if (empty($data)) {
            return;
        }
        $assignments = [];
        foreach (array_keys($data) as $c) {
            $assignments[] = "{$c} = :{$c}";
        }
        $data[$this->primaryKey] = $id;
        DB::run("UPDATE {$this->table} SET " . implode(',', $assignments) . " WHERE {$this->primaryKey} = :{$this->primaryKey}", $data);
    }

    public function delete(int|string $id): void
    {
        DB::run("DELETE FROM {$this->table} WHERE {$this->primaryKey} = :id", ['id' => $id]);
    }

    public function count(?string $where = null, array $params = []): int
    {
        $sql = "SELECT COUNT(*) AS c FROM {$this->table}";
        if ($where) {
            $sql .= " WHERE {$where}";
        }
        $row = DB::fetch($sql, $params);
        return (int) ($row['c'] ?? 0);
    }
}
