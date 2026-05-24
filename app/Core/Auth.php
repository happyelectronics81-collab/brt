<?php

namespace App\Core;

use App\Models\User;

class Auth
{
    private static ?array $cached = null;

    public static function login(int $userId): void
    {
        Session::regenerate();
        Session::set('user_id', $userId);
        self::$cached = null;
    }

    public static function logout(): void
    {
        Session::forget('user_id');
        self::$cached = null;
    }

    public static function id(): ?int
    {
        $id = Session::get('user_id');
        return $id ? (int) $id : null;
    }

    public static function check(): bool
    {
        return self::user() !== null;
    }

    public static function user(): ?array
    {
        if (self::$cached !== null) {
            return self::$cached;
        }
        $id = self::id();
        if (!$id) {
            return null;
        }
        $u = (new User())->find($id);
        if (!$u || ((int) ($u['is_blocked'] ?? 0)) === 1) {
            self::logout();
            return null;
        }
        self::$cached = $u;
        return $u;
    }

    public static function isAdmin(): bool
    {
        $u = self::user();
        return $u !== null && in_array($u['role'] ?? '', ['admin', 'editor'], true);
    }

    public static function isSuperAdmin(): bool
    {
        $u = self::user();
        return $u !== null && ($u['role'] ?? '') === 'admin';
    }
}
