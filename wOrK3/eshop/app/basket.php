<p><a href="/catalog">Вернуться в каталог</a></p>
<h1>Ваша корзина</h1>
<?php $items = Eshop::getItemsFromBasket(); $inBasket = true; ?>
<?php if (!$items): ?>
<p>Корзина пуста.</p>
<?php else: ?>
<?php require __DIR__ . '/items_table.php'; ?>
<p><a href="/create_order">Оформить заказ</a></p>
<?php endif ?>
