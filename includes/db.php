<?php
// Central DB connection
try {
    $conn = new PDO("sqlite:" . __DIR__ . "/../nutrition_store.db");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Migrate legacy orders table to summary/orders + items schema if needed
    $ordersTable = $conn->query("SELECT name FROM sqlite_master WHERE type='table' AND name='orders'")->fetchColumn();
    if ($ordersTable) {
        $columns = [];
        $stmt = $conn->query("PRAGMA table_info('orders')");
        foreach ($stmt as $col) {
            $columns[] = $col['name'];
        }

        if (in_array('product_id', $columns) && in_array('quantity', $columns) && in_array('total_price', $columns)) {
            // Save old line-item orders under a legacy table name and recreate the modern summary orders table
            if ($conn->query("SELECT name FROM sqlite_master WHERE type='table' AND name='orders_legacy'")->fetchColumn()) {
                $conn->exec("DROP TABLE IF EXISTS orders_legacy");
            }
            $conn->exec("ALTER TABLE orders RENAME TO orders_legacy");
        }
    }

    $conn->exec("CREATE TABLE IF NOT EXISTS orders (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        user_id INTEGER NOT NULL,
        total_amount REAL NOT NULL,
        status TEXT DEFAULT 'Pending',
        payment_mode TEXT DEFAULT 'Online Payment',
        delivery_date DATETIME,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        order_date DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY(user_id) REFERENCES users(id)
    )");

    $orderColumns = [];
    $stmt = $conn->query("PRAGMA table_info('orders')");
    foreach ($stmt as $col) {
        $orderColumns[] = $col['name'];
    }

    if (!in_array('payment_mode', $orderColumns)) {
        $conn->exec("ALTER TABLE orders ADD COLUMN payment_mode TEXT DEFAULT 'Online Payment'");
    }
    if (!in_array('delivery_date', $orderColumns)) {
        $conn->exec("ALTER TABLE orders ADD COLUMN delivery_date DATETIME");
    }

    $conn->exec("CREATE TABLE IF NOT EXISTS order_items (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        order_id INTEGER NOT NULL,
        product_id INTEGER NOT NULL,
        quantity INTEGER NOT NULL,
        price REAL NOT NULL,
        FOREIGN KEY(order_id) REFERENCES orders(id),
        FOREIGN KEY(product_id) REFERENCES products(id)
    )");
} catch (Exception $e) {
    die("❌ Database connection failed: " . $e->getMessage());
}
?>
