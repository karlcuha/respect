<?php
requirePost();
$book = new Book();
$book->title = field('title', 200);
$book->author = field('author', 150);
$price = str_replace(',', '.', field('price', 11));
$year = field('pubyear', 4);
if (!preg_match('/^\d{1,8}(\.\d{1,2})?$/D', $price) || !preg_match('/^[1-9]\d{3}$/D', $year)) {
    throw new DomainException('Проверьте цену и год издания.');
}
$book->price = $price;
$book->pubyear = (int)$year;
Eshop::addItemToCatalog($book);
$_SESSION['message'] = 'Книга добавлена.';
go('/admin/add_item_to_catalog');
