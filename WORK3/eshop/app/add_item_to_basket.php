<?php
requirePost();
Eshop::addItemToBasket(itemId());
go('/catalog');
