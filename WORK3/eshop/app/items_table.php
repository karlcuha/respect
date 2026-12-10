<?php $total = 0; ?>
<table>
<tr><th>№</th><th>Название</th><th>Автор</th><th>Год издания</th><th>Цена, руб.</th><th>Количество</th>
<?php if ($inBasket): ?><th>Удалить</th><?php endif ?></tr>
<?php foreach ($items as $i => $book): ?>
<?php $total += (int)str_replace('.', '', $book->price) * $book->quantity; ?>
<tr>
<td><?= $i + 1 ?></td><td><?= h($book->title) ?></td><td><?= h($book->author) ?></td>
<td><?= $book->pubyear ?></td><td><?= h($book->price) ?></td><td><?= $book->quantity ?></td>
<?php if ($inBasket): ?>
<td><form method="post" action="/remove_item_from_basket">
<?= tokenField() ?><input type="hidden" name="id" value="<?= $book->id ?>"><button>Удалить</button>
</form></td>
<?php endif ?>
</tr>
<?php endforeach ?>
</table>
<p>Итого: <?= number_format($total / 100, 2, ',', ' ') ?> руб.</p>
