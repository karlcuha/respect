<?php
if (PHP_SAPI !== 'cli') exit;
require __DIR__ . '/core/init.php';
$user = new User();
echo "Логин: ";
$user->login = trim(fgets(STDIN));
echo "Почта: ";
$user->email = trim(fgets(STDIN));
echo "Пароль: ";
$user->password = rtrim(fgets(STDIN), "\r\n");
if (!$user->login || !$user->password || strlen($user->password) > 72 || !filter_var($user->email, FILTER_VALIDATE_EMAIL)) {
    exit("Проверьте введённые данные.\n");
}
if (Eshop::userCheck($user)) exit("Логин уже занят.\n");
Eshop::userAdd($user);
echo "Администратор создан.\n";
