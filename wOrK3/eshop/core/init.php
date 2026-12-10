<?php
require_once __DIR__ . '/db.php';
spl_autoload_register(function ($class) {
    $file = __DIR__ . '/' . $class . '.class.php';
    if (is_file($file)) require_once $file;
});
Eshop::init(DB);
if (PHP_SAPI === 'cli') return;

session_start();
Basket::init();
$_SESSION['token'] ??= bin2hex(random_bytes(24));
$path = rtrim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
if (($path === '/admin' || str_starts_with($path, '/admin/')) && !Eshop::isAdmin()) {
    go('/enter');
}

function go(string $path): never {
    header('Location: ' . $path, true, 303);
    exit;
}
function h(string $text): string {
    return htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function field(string $name, int $max): string {
    $raw = $_POST[$name] ?? null;
    $value = is_string($raw) ? Cleaner::str($raw) : '';
    if ($value === '' || !preg_match('/^.{1,' . $max . '}$/usD', $value)) {
        throw new DomainException('Проверьте поле «' . $name . '».');
    }
    return $value;
}
function emailField(): string {
    $email = field('email', 254);
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) throw new DomainException('Проверьте адрес почты.');
    return $email;
}
function passwordField(): string {
    $password = $_POST['password'] ?? '';
    if (!is_string($password) || $password === '' || strlen($password) > 72 || str_contains($password, "\0")) {
        throw new DomainException('Проверьте пароль (до 72 байт).');
    }
    return $password;
}
function requirePost(): void {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Allow: POST');
        http_response_code(405);
        exit('Используйте форму.');
    }
    if (!is_string($_POST['token'] ?? null) || !hash_equals($_SESSION['token'], $_POST['token'])) {
        http_response_code(403);
        exit('Обновите страницу формы.');
    }
}
function tokenField(): string {
    return '<input type="hidden" name="token" value="' . h($_SESSION['token']) . '">';
}
function itemId(): int {
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 2147483647]]);
    if (!$id) throw new DomainException('Укажите книгу.');
    return $id;
}
