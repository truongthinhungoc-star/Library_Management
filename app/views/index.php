<?php
/** @var array<string, mixed> $user */
/** @var string $csrfToken */
/** @var string $basePath */
/** @var callable $e */
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trang chủ - Library Management</title>
    <link rel="stylesheet" href="<?= $e($basePath) ?>/assets/css/style.css">
</head>
<body>
    <header class="topbar">
        <div class="container topbar-inner">
            <span class="brand">Library Management</span>

            <form method="post" action="<?= $e($basePath) ?>/logout">
                <input type="hidden" name="csrf_token" value="<?= $e($csrfToken) ?>">
                <button type="submit" class="btn btn-outline">Đăng xuất</button>
            </form>
        </div>
    </header>

    <main class="container page-content">
        <section class="welcome-card">
            <h1>Xin chào, <?= $e($user['full_name']) ?>!</h1>
            <p>Bạn đã đăng nhập thành công với email <strong><?= $e($user['email']) ?></strong>.</p>
            <p>
                Vai trò:
                <span class="badge"><?= $e($user['role'] ?? 'user') ?></span>
            </p>
        </section>
    </main>
</body>
</html>
