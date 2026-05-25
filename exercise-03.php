<?php

// =====================
// Интерфейс
// =====================

interface DatabaseWrapper
{
    // Вставляет новую запись в таблицу, возвращает полученный объект как массив
    public function insert(array $tableColumns, array $values): array;

    // Редактирует строку под конкретным id, возвращает результат после изменения
    public function update(int $id, array $values): array;

    // Поиск по id
    public function find(int $id): array;

    // Удаление по id
    public function delete(int $id): bool;
}

// =====================
// Базовый класс
// =====================

abstract class BaseTable implements DatabaseWrapper
{
    protected PDO $pdo;
    protected string $table;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function insert(array $tableColumns, array $values): array
    {
        $columns     = implode(', ', $tableColumns);
        $placeholders = implode(', ', array_fill(0, count($values), '?'));

        $stmt = $this->pdo->prepare(
            "INSERT INTO {$this->table} ($columns) VALUES ($placeholders)"
        );
        $stmt->execute($values);

        $id = (int) $this->pdo->lastInsertId();
        return $this->find($id);
    }

    public function update(int $id, array $values): array
    {
        $setParts = [];
        foreach (array_keys($values) as $col) {
            $setParts[] = "$col = ?";
        }
        $set = implode(', ', $setParts);

        $stmt = $this->pdo->prepare(
            "UPDATE {$this->table} SET $set WHERE id = ?"
        );
        $stmt->execute([...array_values($values), $id]);

        return $this->find($id);
    }

    public function find(int $id): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT * FROM {$this->table} WHERE id = ?"
        );
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: [];
    }

    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare(
            "DELETE FROM {$this->table} WHERE id = ?"
        );
        $stmt->execute([$id]);
        return $stmt->rowCount() > 0;
    }
}

// =====================
// Классы таблиц
// =====================

class ShopTable extends BaseTable
{
    protected string $table = 'shop';
}

class ProductTable extends BaseTable
{
    protected string $table = 'product';
}

class ClientTable extends BaseTable
{
    protected string $table = 'client';
}

class OrderTable extends BaseTable
{
    protected string $table = '`order`';
}

class OrderProductTable extends BaseTable
{
    protected string $table = 'order_product';
}

// =====================
// Инициализация БД
// =====================

$pdo = new PDO('sqlite::memory:');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->exec('PRAGMA foreign_keys = ON');

// Создаём таблицы
$pdo->exec("
    CREATE TABLE IF NOT EXISTS shop (
        id      INTEGER PRIMARY KEY AUTOINCREMENT,
        name    TEXT NOT NULL,
        address TEXT NOT NULL
    );

    CREATE TABLE IF NOT EXISTS product (
        id      INTEGER PRIMARY KEY AUTOINCREMENT,
        shop_id INTEGER NOT NULL,
        name    TEXT    NOT NULL,
        price   REAL    NOT NULL,
        count   INTEGER NOT NULL DEFAULT 0
    );

    CREATE TABLE IF NOT EXISTS client (
        id    INTEGER PRIMARY KEY AUTOINCREMENT,
        name  TEXT NOT NULL,
        phone TEXT NOT NULL
    );

    CREATE TABLE IF NOT EXISTS `order` (
        id         INTEGER PRIMARY KEY AUTOINCREMENT,
        shop_id    INTEGER NOT NULL,
        client_id  INTEGER NOT NULL,
        created_at TEXT    NOT NULL DEFAULT (datetime('now'))
    );

    CREATE TABLE IF NOT EXISTS order_product (
        id         INTEGER PRIMARY KEY AUTOINCREMENT,
        order_id   INTEGER NOT NULL,
        product_id INTEGER NOT NULL,
        price      REAL    NOT NULL
    );
");

// =====================
// Демонстрация
// =====================

$shops    = new ShopTable($pdo);
$products = new ProductTable($pdo);
$clients  = new ClientTable($pdo);
$orders   = new OrderTable($pdo);

// --- Магазины ---
echo "=== Вставка магазина ===" . PHP_EOL;
$shop1 = $shops->insert(['name', 'address'], ['Электроника Плюс', 'ул. Ленина, 1']);
$shop2 = $shops->insert(['name', 'address'], ['Мир Техники', 'пр. Мира, 15']);
print_r($shop1);

echo "=== Обновление магазина ===" . PHP_EOL;
$updated = $shops->update($shop1['id'], ['address' => 'ул. Ленина, 999']);
print_r($updated);

echo "=== Поиск магазина по id ===" . PHP_EOL;
print_r($shops->find($shop2['id']));

// --- Продукты ---
echo "=== Вставка продуктов ===" . PHP_EOL;
$p1 = $products->insert(['shop_id', 'name', 'price', 'count'], [$shop1['id'], 'Смартфон Samsung', 35000, 10]);
$p2 = $products->insert(['shop_id', 'name', 'price', 'count'], [$shop1['id'], 'Ноутбук Lenovo', 75000, 5]);
print_r($p1);
print_r($p2);

// --- Клиенты ---
echo "=== Вставка клиентов ===" . PHP_EOL;
$c1 = $clients->insert(['name', 'phone'], ['Иван Иванов', '+7-900-111-22-33']);
$c2 = $clients->insert(['name', 'phone'], ['Мария Петрова', '+7-900-444-55-66']);
print_r($c1);

// --- Заказы ---
echo "=== Вставка заказа ===" . PHP_EOL;
$o1 = $orders->insert(['shop_id', 'client_id', 'created_at'], [$shop1['id'], $c1['id'], '2024-01-15 10:00:00']);
print_r($o1);

// --- Удаление ---
echo "=== Удаление клиента ===" . PHP_EOL;
$result = $clients->delete($c2['id']);
echo "Удалён: " . ($result ? 'да' : 'нет') . PHP_EOL;

echo "=== Поиск удалённого клиента ===" . PHP_EOL;
$notFound = $clients->find($c2['id']);
echo "Найден: " . (empty($notFound) ? 'нет' : 'да') . PHP_EOL;
