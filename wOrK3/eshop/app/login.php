<?php
requirePost();
$user = new User();
$user->login = field('login', 80);
$user->password = passwordField();
if (!Eshop::logIn($user)) {
    $_SESSION['message'] = 'Неверный логин или пароль.';
    go('/enter');
}
go('/admin');
