<?php

namespace App\Support;

use App\Contracts\DataStore;

class Auth
{
    private static ?array $user = null;

    private static bool $loaded = false;

    public static function user(): ?array
    {
        if (! self::$loaded) {
            $id = session('uid');
            self::$user = $id ? app(DataStore::class)->find('users', $id) : null;
            self::$loaded = true;
        }

        return self::$user;
    }

    public static function login(array $user): void
    {
        session()->regenerate();
        session(['uid' => $user['id']]);
        self::$user = $user;
        self::$loaded = true;
    }

    public static function logout(): void
    {
        session()->invalidate();
        session()->regenerateToken();
        self::$user = null;
        self::$loaded = true;
    }
}
