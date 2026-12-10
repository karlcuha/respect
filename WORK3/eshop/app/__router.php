<?php
if ($path === '' || $path === '/index.php') go('/catalog');
$routes = [
    '/catalog' => 'catalog', '/basket' => 'basket', '/enter' => 'enter', '/login' => 'login',
    '/add_item_to_basket' => 'add_item_to_basket', '/remove_item_from_basket' => 'remove_item_from_basket',
    '/create_order' => 'create_order', '/save_order' => 'save_order', '/admin' => 'admin/admin',
    '/admin/add_item_to_catalog' => 'admin/add_item_to_catalog', '/admin/save_item_to_catalog' => 'admin/save_item_to_catalog',
    '/admin/orders' => 'admin/orders', '/admin/create_user' => 'admin/create_user',
    '/admin/save_user' => 'admin/save_user', '/admin/logout' => 'admin/logout'
];
if (!isset($routes[$path])) {
    http_response_code(404);
    require __DIR__ . '/404.php';
    return;
}
require __DIR__ . '/' . $routes[$path] . '.php';
