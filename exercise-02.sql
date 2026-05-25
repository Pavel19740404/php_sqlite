-- Задание 2. Работа с базой данных (SQLite)

-- Включаем поддержку внешних ключей
PRAGMA foreign_keys = ON;

-- =====================
-- Создание таблиц
-- =====================

CREATE TABLE IF NOT EXISTS shop (
    id      INTEGER PRIMARY KEY AUTOINCREMENT,
    name    TEXT    NOT NULL,
    address TEXT    NOT NULL
);

CREATE TABLE IF NOT EXISTS product (
    id      INTEGER PRIMARY KEY AUTOINCREMENT,
    shop_id INTEGER NOT NULL,
    name    TEXT    NOT NULL,
    price   REAL    NOT NULL,
    count   INTEGER NOT NULL DEFAULT 0,
    FOREIGN KEY (shop_id) REFERENCES shop(id)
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
    created_at TEXT    NOT NULL DEFAULT (datetime('now')),
    FOREIGN KEY (shop_id)   REFERENCES shop(id),
    FOREIGN KEY (client_id) REFERENCES client(id)
);

CREATE TABLE IF NOT EXISTS order_product (
    id         INTEGER PRIMARY KEY AUTOINCREMENT,
    order_id   INTEGER NOT NULL,
    product_id INTEGER NOT NULL,
    price      REAL    NOT NULL,
    FOREIGN KEY (order_id)   REFERENCES `order`(id),
    FOREIGN KEY (product_id) REFERENCES product(id)
);

-- =====================
-- Заполнение таблиц
-- =====================

-- Магазины
INSERT INTO shop (name, address) VALUES
    ('Электроника Плюс', 'ул. Ленина, 1'),
    ('Мир Техники',      'пр. Мира, 15'),
    ('ТехноМаркет',      'ул. Садовая, 32'),
    ('Цифровой Век',     'ул. Советская, 7'),
    ('МегаТех',          'пр. Победы, 100');

-- Продукты
INSERT INTO product (shop_id, name, price, count) VALUES
    (1, 'Смартфон Samsung',  35000, 10),
    (1, 'Ноутбук Lenovo',    75000, 5),
    (2, 'Планшет Apple',     55000, 8),
    (2, 'Наушники Sony',     8000,  20),
    (3, 'Телевизор LG',      45000, 6),
    (3, 'Клавиатура Logitech', 3500, 30),
    (4, 'Мышь Microsoft',    2500,  50),
    (4, 'Монитор Dell',      25000, 12),
    (5, 'Принтер HP',        15000, 7),
    (5, 'Роутер TP-Link',    4000,  25);

-- Клиенты
INSERT INTO client (name, phone) VALUES
    ('Иван Иванов',    '+7-900-111-22-33'),
    ('Мария Петрова',  '+7-900-444-55-66'),
    ('Пётр Сидоров',   '+7-900-777-88-99'),
    ('Анна Козлова',   '+7-900-123-45-67'),
    ('Дмитрий Новиков','+7-900-987-65-43');

-- Заказы
INSERT INTO `order` (shop_id, client_id, created_at) VALUES
    (1, 1, '2024-01-15 10:00:00'),
    (1, 2, '2024-01-16 11:30:00'),
    (2, 3, '2024-01-17 14:00:00'),
    (3, 4, '2024-01-18 09:00:00'),
    (4, 5, '2024-01-19 16:00:00');

-- Соответствие заказов и продуктов
INSERT INTO order_product (order_id, product_id, price) VALUES
    (1, 1, 35000),
    (1, 2, 75000),
    (2, 1, 35000),
    (3, 3, 55000),
    (3, 4, 8000),
    (4, 5, 45000),
    (4, 6, 3500),
    (5, 7, 2500),
    (5, 8, 25000);
