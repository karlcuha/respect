<?php
class Basket {
    public static array $items = [];

    public static function init(): void {
        if (!self::read()) {
            self::create();
        }
    }

    public static function create(): void {
        self::$items = ['order-id' => bin2hex(random_bytes(16))];
        self::save();
    }

    public static function read(): bool {
        $raw = $_COOKIE['eshop'] ?? '';
        $data = is_string($raw) ? json_decode($raw, true) : null;
        if (!is_array($data) || !is_string($data['order-id'] ?? null)
            || !preg_match('/^[a-f0-9]{32}$/D', $data['order-id']) || count($data) > 61) {
            return false;
        }
        foreach ($data as $id => $quantity) {
            if ($id === 'order-id') continue;
            if (!is_int($id) || $id < 1 || $id > 2147483647 ||
                !is_int($quantity) || $quantity < 1 || $quantity > 999) return false;
        }
        self::$items = $data;
        return true;
    }

    public static function add(int $id): void {
        $quantity = self::$items[$id] ?? 0;
        if ($quantity >= 999 || (!$quantity && count(self::$items) >= 61)) {
            throw new DomainException('Достигнут предел корзины.');
        }
        self::$items[$id] = $quantity + 1;
        self::save();
    }

    public static function remove(int $id): void {
        unset(self::$items[$id]);
        self::save();
    }

    public static function save(): void {
        setcookie('eshop', json_encode(self::$items), [
            'expires' => time() + 30 * 86400, 'path' => '/', 'httponly' => true,
            'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off', 'samesite' => 'Lax'
        ]);
    }
}
