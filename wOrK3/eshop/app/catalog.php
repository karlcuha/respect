<h1>Каталог товаров</h1>
<p class="admin"><a href="/admin">Админка</a></p>
<p>Товаров в <a href="/basket">корзине</a>: <?= array_sum(array_column(Eshop::getItemsFromBasket(), 'quantity')) ?></p>
<table>
<tr><th>Название</th><th>Автор</th><th>Год издания</th><th>Цена, руб.</th><th>В корзину</th></tr>
<?php foreach (Eshop::getItemsFromCatalog() as $book): ?>
<tr>
    <td><?= h($book->title) ?></td><td><?= h($book->author) ?></td>
    <td><?= $book->pubyear ?></td><td><?= h($book->price) ?></td>
    <td><form action="/add_item_to_basket" method="post">
        <?= tokenField() ?><input type="hidden" name="id" value="<?= $book->id ?>">
        <button>Добавить</button>
    </form></td>
</tr>
<?php endforeach ?>
</table>
