<?php
requirePost();
$user = new User();
$user->login = field('login', 80);
$user->email = emailField();
$user->password = passwordField();
if (Eshop::userCheck($user)) throw new DomainException('Логин уже занят.');
Eshop::userAdd($user);
$_SESSION['message'] = 'Администратор добавлен.';
go('/admin');
