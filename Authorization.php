<?php

class Authorization
{
    public static function isLoggedIn()
    {
        return isset($_SESSION['user']);
    }

    public static function requireLogin()
    {
        if (!self::isLoggedIn()) {
            header("Location: login.php");
            exit;
        }
    }

    public static function hasRole($role)
    {
        return self::isLoggedIn()
            && $_SESSION['user']['role'] === $role;
    }

    public static function requireRole($role)
    {
        self::requireLogin();

        if (!self::hasRole($role)) {
            http_response_code(403);
            die("Akses ditolak! Kamu tidak memiliki hak akses.");
        }
    }

    public static function isAdmin()
    {
        return self::hasRole('admin');
    }

    public static function isUser()
    {
        return self::hasRole('user');
    }
}