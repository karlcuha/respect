<?php
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if (PHP_SAPI === 'cli-server' && $uri === '/css/style.css') return false;

try {
    require __DIR__ . '/core/init.php';
    ob_start();
    require __DIR__ . '/app/__router.php';
    $body = ob_get_clean();
    require __DIR__ . '/app/__header.php';
    if (isset($_SESSION['message'])) {
        echo '<p>' . h($_SESSION['message']) . '</p>';
        unset($_SESSION['message']);
    }
    echo $body;
    require __DIR__ . '/app/__footer.php';
} catch (Throwable $e) {
    if (ob_get_level()) ob_clean();
    header('Content-Type: text/html; charset=UTF-8');
    if ($e instanceof DomainException) {
        http_response_code(422);
        echo htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
    } else {
        error_log($e);
        http_response_code(500);
        echo 'Не удалось выполнить операцию. Проверьте подключение к базе данных.';
    }
    echo ' <a href="/catalog">В каталог</a>';
}
