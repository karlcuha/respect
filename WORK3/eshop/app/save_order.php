<?php
requirePost();
$order = new Order();
$order->customer = field('customer', 150);
$order->email = emailField();
$order->address = field('address', 255);
$order->phone = field('phone', 50);
Eshop::saveOrder($order);
$_SESSION['message'] = 'Заказ ' . $order->id . ' принят.';
go('/catalog');
