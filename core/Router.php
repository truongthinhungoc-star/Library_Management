<?php

namespace Core;

class Router
{
    /**
     * Danh sách route theo method, ví dụ: ['GET' => [...], 'POST' => [...]].
     */
    private array $routes = [];

    public function get(string $path, mixed $handler): void
    {
        $this->add('GET', $path, $handler);
    }

    public function post(string $path, mixed $handler): void
    {
        $this->add('POST', $path, $handler);
    }

    public function put(string $path, mixed $handler): void
    {
        $this->add('PUT', $path, $handler);
    }

    public function patch(string $path, mixed $handler): void
    {
        $this->add('PATCH', $path, $handler);
    }

    public function delete(string $path, mixed $handler): void
    {
        $this->add('DELETE', $path, $handler);
    }

    /**
     * Đăng ký route với method tùy ý.
     *
     * $handler có thể là:
     * - Closure/callable: fn() => ...
     * - Mảng [Controller::class, 'method']
     * - Chuỗi 'Controller@method' (tự thêm namespace App\Controllers)
     */
    public function add(string $method, string $path, mixed $handler): void
    {
        $method = strtoupper($method);
        $path = $this->normalize($path);

        $this->routes[$method][] = [
            'path' => $path,
            'pattern' => $this->compile($path),
            'handler' => $handler,
        ];
    }

    /**
     * Chạy router và gọi handler tương ứng với request hiện tại.
     */
    public function dispatch(?string $method = null, ?string $uri = null): mixed
    {
        $method = strtoupper($method ?? ($_SERVER['REQUEST_METHOD'] ?? 'GET'));
        $path = $this->resolvePath($uri);

        foreach ($this->routes[$method] ?? [] as $route) {
            if (!preg_match($route['pattern'], $path, $matches)) {
                continue;
            }

            $params = [];
            foreach ($matches as $key => $value) {
                if (is_string($key)) {
                    $params[] = rawurldecode($value);
                }
            }

            return call_user_func_array($this->resolveHandler($route['handler']), $params);
        }

        // Nếu path tồn tại nhưng method không đúng thì trả về 405.
        $allowed = [];
        foreach ($this->routes as $routeMethod => $routes) {
            foreach ($routes as $route) {
                if (preg_match($route['pattern'], $path)) {
                    $allowed[] = $routeMethod;
                    break;
                }
            }
        }

        if ($allowed !== []) {
            http_response_code(405);
            header('Allow: ' . implode(', ', $allowed));
            echo '405 Method Not Allowed';
            return null;
        }

        http_response_code(404);
        echo '404 Not Found';

        return null;
    }

    /**
     * Lấy đường dẫn từ ?url=... (do .htaccess rewrite) hoặc REQUEST_URI.
     */
    private function resolvePath(?string $uri): string
    {
        if ($uri !== null) {
            $path = parse_url($uri, PHP_URL_PATH) ?: '/';
            return $this->normalize($path);
        }

        if (!empty($_GET['url'])) {
            $path = parse_url((string) $_GET['url'], PHP_URL_PATH) ?: '/';
            return $this->normalize($path);
        }

        $path = parse_url((string) ($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH) ?: '/';

        // Bỏ tiền tố thư mục nếu dự án chạy trong thư mục con (vd: /Library_Management/public).
        $basePath = rtrim(str_replace('\\', '/', dirname((string) ($_SERVER['SCRIPT_NAME'] ?? ''))), '/');
        if ($basePath !== '' && $basePath !== '/' && str_starts_with($path, $basePath)) {
            $path = substr($path, strlen($basePath));
        }

        return $this->normalize($path);
    }

    /**
     * Chuẩn hóa path: luôn bắt đầu bằng '/' và bỏ '/' ở cuối.
     */
    private function normalize(string $path): string
    {
        $path = '/' . trim($path, '/');

        return $path === '/' ? '/' : rtrim($path, '/');
    }

    /**
     * Chuyển /books/{id} thành regex, hỗ trợ ràng buộc như /books/{id:\d+}.
     */
    private function compile(string $path): string
    {
        $parts = preg_split(
            '/(\{[a-zA-Z_][a-zA-Z0-9_]*(?::[^}]+)?\})/',
            $path,
            -1,
            PREG_SPLIT_DELIM_CAPTURE
        );

        $regex = '';
        foreach ($parts as $index => $part) {
            if ($index % 2 === 0) {
                $regex .= preg_quote($part, '#');
                continue;
            }

            preg_match('/^\{([a-zA-Z_][a-zA-Z0-9_]*)(?::(.+))?\}$/', $part, $matches);
            $name = $matches[1];
            $constraint = $matches[2] ?? '[^/]+';

            $regex .= '(?P<' . $name . '>' . $constraint . ')';
        }

        return '#^' . $regex . '$#';
    }

    /**
     * Chuyển handler 'Controller@method' hoặc [Controller::class, 'method']
     * thành callable [new Controller(), 'method'].
     */
    private function resolveHandler(mixed $handler): callable
    {
        if (is_string($handler) && str_contains($handler, '@')) {
            [$controller, $action] = explode('@', $handler, 2);

            if (!str_contains($controller, '\\')) {
                $controller = 'App\\Controllers\\' . $controller;
            }

            if (!class_exists($controller)) {
                throw new \RuntimeException("Controller not found: {$controller}");
            }

            $handler = [$controller, $action];
        }

        if (is_array($handler) && isset($handler[0], $handler[1]) && is_string($handler[0]) && class_exists($handler[0])) {
            $handler = [new $handler[0](), $handler[1]];
        }

        if (!is_callable($handler)) {
            throw new \InvalidArgumentException('Route handler is not callable');
        }

        return $handler;
    }
}
