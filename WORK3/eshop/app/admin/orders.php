<h1>Поступившие заказы</h1>
<a href="/admin">Назад в админку</a>
<?php $empty = true; $inBasket = false; ?>
<?php foreach (Eshop::getOrders() as $order): ?>
<?php $empty = false; ?>
<hr><h2>Заказ <?= h($order->id) ?></h2>
<p>Заказчик: <?= h($order->customer) ?></p>
<p>Email: <?= h($order->email) ?></p>
<p>Телефон: <?= h($order->phone) ?></p>
<p>Адрес доставки: <?= h($order->address) ?></p>
<p>Дата заказа: <?= h($order->created) ?></p>
<?php $items = $order->items; require dirname(__DIR__) . '/items_table.php'; ?>
<?php endforeach ?>
<?php if ($empty): ?><p>Заказов пока нет.</p><?php endif ?>
