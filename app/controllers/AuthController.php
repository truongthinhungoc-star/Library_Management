<?php

namespace App\Controllers;

use App\Models\User;
use Core\Database;
use Core\Middleware;

class AuthController
{
    private User $user;

    public function __construct()
    {
        $this->user = new User(Database::getConnection());
    }

    /**
     * Trang chủ sau khi đăng nhập (GET /).
     */
    public function index(): void
    {
        Middleware::auth();

        $user = $this->user->findById((int) $_SESSION['user_id']);

        if ($user === false) {
            $this->destroySession();
            Middleware::redirect('login');
        }

        $this->render('index', [
            'user' => $user,
            'csrfToken' => $this->csrfToken(),
            'basePath' => Middleware::basePath(),
        ]);
    }

    /**
     * Hiển thị form đăng nhập (GET /login).
     */
    public function showLogin(): void
    {
        Middleware::guest();

        $this->render('auth/login', [
            'errors' => [],
            'email' => '',
            'csrfToken' => $this->csrfToken(),
            'basePath' => Middleware::basePath(),
        ]);
    }

    /**
     * Xử lý đăng nhập (POST /login).
     */
    public function login(): void
    {
        Middleware::guest();

        $email = trim((string) ($_POST['email'] ?? ''));  //sangsang939303@
        $password = (string) ($_POST['password'] ?? '');
        $errors = [];

     

        if ($email === '') {
            $errors[] = 'Vui lòng nhập email.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Email không hợp lệ.';
        }

        if ($password === '') {
            $errors[] = 'Vui lòng nhập mật khẩu.';
        }

        $user = false;

        if ($errors === []) {
            $user = $this->user->findByEmail($email);

            if ($user === false || !password_verify($password, (string) $user['password'])) {
                $errors[] = 'Email hoặc mật khẩu không đúng.';
            } 
        }

        if ($errors !== []) {
            http_response_code(422);

            $this->render('auth/login', [
                'errors' => $errors,
                'email' => $email,
                'csrfToken' => $this->csrfToken(),
                'basePath' => Middleware::basePath(),
            ]);

            return;
        }

        session_regenerate_id(true);
        $_SESSION['user_id'] = (int) $user['user_id'];

        Middleware::redirect('/home');
    }

    /**
     * Đăng xuất (POST /logout).
     */
    public function logout(): void
    {
        if (!$this->verifyCsrf($_POST['csrf_token'] ?? null)) {
            http_response_code(403);
            echo '403 Forbidden';
            return;
        }

        $this->destroySession();

        Middleware::redirect('login');
    }

    private function csrfToken(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf_token'];
    }

    private function verifyCsrf(mixed $token): bool
    {
        return is_string($token)
            && !empty($_SESSION['csrf_token'])
            && hash_equals($_SESSION['csrf_token'], $token);
    }

    private function destroySession(): void
    {
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        session_destroy();
    }

    /**
     * Render view trong app/views.
     */
    private function render(string $view, array $data = []): void
    {
        $viewFile = dirname(__DIR__) . '/views/' . $view . '.php';

        if (!is_file($viewFile)) {
            throw new \RuntimeException("View not found: {$view}");
        }

        $e = static fn (mixed $value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');

        extract($data, EXTR_SKIP);

        require $viewFile;
    }
    
}
