<?php

namespace App\Models;

use App\Core\DB;
use App\Core\Model;

class User extends Model
{
    protected string $table = 'users';

    public function findByEmail(string $email): ?array
    {
        return $this->findBy('email', strtolower(trim($email)));
    }

    public function create(string $name, string $email, string $password, string $role = 'user'): int
    {
        $id = $this->insert([
            'name'          => $name,
            'email'         => strtolower(trim($email)),
            'password_hash' => password_hash($password, PASSWORD_BCRYPT),
            'role'          => $role,
        ]);
        return (int) $id;
    }

    public function updatePassword(int $id, string $password): void
    {
        $this->update($id, ['password_hash' => password_hash($password, PASSWORD_BCRYPT)]);
    }

    public function setResetToken(int $id, string $token, int $expires): void
    {
        DB::run('UPDATE users SET reset_token = :t, reset_expires = :e WHERE id = :id', [
            't' => $token, 'e' => $expires, 'id' => $id,
        ]);
    }

    public function findByResetToken(string $token): ?array
    {
        $row = DB::fetch('SELECT * FROM users WHERE reset_token = :t', ['t' => $token]);
        if (!$row) {
            return null;
        }
        if ((int) $row['reset_expires'] < time()) {
            return null;
        }
        return $row;
    }

    public function clearResetToken(int $id): void
    {
        DB::run('UPDATE users SET reset_token = NULL, reset_expires = NULL WHERE id = :id', ['id' => $id]);
    }

    public function listAll(): array
    {
        return DB::fetchAll('SELECT * FROM users ORDER BY created_at DESC');
    }

    public function purchases(int $userId): array
    {
        return DB::fetchAll(
            'SELECT o.* FROM orders o WHERE o.user_id = :u AND o.status = :s ORDER BY o.created_at DESC',
            ['u' => $userId, 's' => 'paid']
        );
    }
}
