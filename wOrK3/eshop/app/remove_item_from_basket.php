<?php
requirePost();
Eshop::removeItemFromBasket(itemId());
go('/basket');
