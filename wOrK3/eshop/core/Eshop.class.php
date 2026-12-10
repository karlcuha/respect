<?php
class Eshop {
    private static PDO $db;

    public static function init(array $settings): void {
        $dsn = "mysql:host={$settings['HOST']};port={$settings['PORT']};dbname={$settings['NAME']};charset=utf8mb4";
        self::$db = new PDO($dsn, $settings['USER'], $settings['PASS'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_EMULATE_PREPARES => false
        ]);
    }

    private static function call(string $query, array $params = [], string $class = ''): array {
        $stmt = self::$db->prepare($query);
        $stmt->execute($params);
        try {
            return $class === '' ? [] : $stmt->fetchAll(PDO::FETCH_CLASS, $class);
        } finally {
            $stmt->closeCursor();
        }
    }

    public static function addItemToCatalog(Book $book): void {
        self::call('CALL spAddItemToCatalog(?,?,?,?)', [$book->title, $book->author, $book->price, $book->pubyear]);
    }

    public static function getItemsFromCatalog(): Iterator {
        return new ArrayIterator(self::call('CALL spGetCatalog()', [], Book::class));
    }

    public static function addItemToBasket(int $id): void {
        $item = [['id' => $id, 'quantity' => 1]];
        if (!self::call('CALL spGetItemsForBasket(?)', [json_encode($item)], Book::class)) {
            throw new DomainException('Книга не найдена.');
        }
        Basket::add($id);
    }

    public static function removeItemFromBasket(int $id): void {
        Basket::remove($id);
    }

    public static function getItemsFromBasket(): array {
        $rows = [];
        foreach (Basket::$items as $id => $quantity) {
            if ($id !== 'order-id') $rows[] = ['id' => $id, 'quantity' => $quantity];
        }
        return self::call('CALL spGetItemsForBasket(?)', [json_encode($rows)], Book::class);
    }

    public static function saveOrder(Order $order): void {
        $order->id = Basket::$items['order-id'];
        self::$db->beginTransaction();
        try {
            $order->items = self::getItemsFromBasket();
            if (!$order->items || count($order->items) !== count(Basket::$items) - 1) {
                throw new DomainException('Проверьте состав корзины перед заказом.');
            }
            self::call('CALL spSaveOrder(?,?,?,?,?)', [$order->id, $order->customer, $order->email, $order->phone, $order->address]);
            foreach ($order->items as $book) {
                self::call('CALL spSaveOrderedItems(?,?,?)', [$order->id, $book->id, $book->quantity]);
            }
            self::$db->commit();
        } catch (Throwable $e) {
            self::$db->rollBack();
            throw $e;
        }
        Basket::create();
    }

    public static function getOrders(): Iterator {
        foreach (self::call('CALL spGetOrders()', [], Order::class) as $order) {
            $order->items = self::call('CALL spGetOrderedItems(?)', [$order->id], Book::class);
            yield $order;
        }
    }

    public static function createHash(string $password): string {
        return password_hash($password, PASSWORD_DEFAULT);
    }

    public static function userAdd(User $user): void {
        self::call('CALL spSaveAdmin(?,?,?)', [$user->login, self::createHash($user->password), $user->email]);
    }

    public static function userGet(User $user): User {
        $users = self::call('CALL spGetAdmin(?)', [$user->login], User::class);
        if (!$users) throw new OutOfBoundsException('Пользователь не найден.');
        return $users[0];
    }

    public static function userCheck(User $user): bool {
        try {
            self::userGet($user);
            return true;
        } catch (OutOfBoundsException $e) {
            return false;
        }
    }

    public static function isAdmin(): bool {
        return isset($_SESSION['admin']);
    }

    public static function logIn(User $user): bool {
        try {
            $saved = self::userGet($user);
        } catch (OutOfBoundsException $e) {
            return false;
        }
        if (!password_verify($user->password, $saved->password)) return false;
        session_regenerate_id(true);
        $_SESSION['admin'] = $saved->id;
        return true;
    }

    public static function logOut(): void {
        unset($_SESSION['admin'], $_SESSION['token']);
        session_regenerate_id(true);
    }
}
