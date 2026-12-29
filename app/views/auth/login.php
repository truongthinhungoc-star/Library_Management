<?php
/** @var array<int, string> $errors */
/** @var string $email */
/** @var string $csrfToken */
/** @var string $basePath */
/** @var callable $e */
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập - Library Management</title>
    <link rel="stylesheet" href="<?= $e($basePath) ?>/assets/css/style.css">
</head>
<body class="auth-page">
    <main class="auth-card">
        <h1>Đăng nhập</h1>
        <p class="auth-subtitle">Hệ thống Quản lý Thư viện</p>

        <?php if ($errors !== []): ?>
            <div class="alert alert-error">
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?= $e($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="post" action="<?= $e($basePath) ?>/login" novalidate>
            <input type="hidden" name="csrf_token" value="<?= $e($csrfToken) ?>">

            <div class="form-group">
                <label for="email">Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="<?= $e($email) ?>"
                    placeholder="you@example.com"
                    autocomplete="email"
                    autofocus
                    required
                >
            </div>

            <div class="form-group">
                <label for="password">Mật khẩu</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Nhập mật khẩu"
                    autocomplete="current-password"
                    required
                >
            </div>

            <button type="submit" class="btn btn-primary btn-block">Đăng nhập</button>
        </form>
    </main>
</body>
</html>
