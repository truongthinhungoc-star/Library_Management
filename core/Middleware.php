<?php

namespace Core;

class Middleware
{
    /**
     * Bắt đầu session nếu chưa có.
     */
    public static function startSession(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    /**
     * Chỉ cho phép người dùng đã đăng nhập.
     */
    public static function auth(): void
    {
        if (empty($_SESSION['user_id'])) {
            self::redirect('login');
        }
    }

    /**
     * Chỉ cho phép khách (chưa đăng nhập), ví dụ trang đăng nhập.
     */
    public static function guest(): void
    {
        if (!empty($_SESSION['user_id'])) {
            self::redirect('home');
        }
    }

    /**
     * Điều hướng và dừng request hiện tại.
     */
    public static function redirect(string $path): never
    {
        header('Location: ' . self::basePath() . '/' . ltrim($path, '/'));
        exit;
    }

    /**
     * Lấy đường dẫn gốc của ứng dụng, ví dụ: /Library_Management/public.
     */
    public static function basePath(): string
    {
        $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
        $basePath = rtrim(str_replace('\\', '/', dirname($scriptName)), '/');

        return ($basePath === '' || $basePath === '/' || $basePath === '.') ? '' : $basePath;
    }
}
