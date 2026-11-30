<?php
if (session_status() !== PHP_SESSION_ACTIVE) session_start();

require_once __DIR__ . '/db.php';

function h($value): string {
     return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function is_logged_in(): bool {
     return isset($_SESSION['user']['user_id']);
}

function is_admin(): bool {
     return is_logged_in() && ($_SESSION['user']['role'] ?? '') === 'admin';
}

function require_login(): void {
     if (!is_logged_in()) {
         header('Location: login.php');
         exit;
    }
}

function require_admin(): void {
     if (!is_admin()) {
         http_response_code(403);
         exit('Доступ дозволено лише адміністратору.');
    }
}

function flash(string $message, string $type='success'): void {
     $_SESSION['flash'] = ['message'=>$message, 'type'=>$type];
}

function show_flash(): void {
     if (!empty($_SESSION['flash'])) {
         $f=$_SESSION['flash'];
         echo '<div class="notice '.h($f['type']).'">'.h($f['message']).'</div>';
         unset($_SESSION['flash']);
    }
}

function page_header(string $title): void
{
    ?>
    <!doctype html>
    <html lang="uk">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title><?= h($title) ?> — GymLab</title>
        <link rel="stylesheet" href="assets/style.css">
    </head>
    <body>
        <header class="top">
            <a class="brand" href="index.php">GymLab</a>

            <nav>
                <a href="index.php">Відвідування</a>
                <a href="memberships.php">Абонементи</a>
                <a href="workouts.php">Тренування</a>
                <a href="trainers.php">Тренери</a>
                <a href="comments.php">Коментарі</a>

                <?php if (is_admin()): ?>
                    <a href="admin.php">Адмінпанель</a>
                <?php endif; ?>

                <?php if (is_logged_in()): ?>
                    <a href="profile.php">Профіль</a>
                    <a href="logout.php">
                        Вийти (<?= h($_SESSION['user']['first_name']) ?>)
                    </a>
                <?php else: ?>
                    <a href="register.php">Реєстрація</a>
                    <a href="login.php">Вхід</a>
                <?php endif; ?>
            </nav>
        </header>

        <main class="container">
            <h1><?= h($title) ?></h1>
            <?php show_flash(); ?>
    <?php
}

/**
 * Завершує HTML-сторінку без додаткового видимого футера.
 */
function page_footer(): void
{
    ?>
        </main>
    </body>
    </html>
    <?php
}
