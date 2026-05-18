<?php
session_start();
include("includes/db.php");
include("includes/header.php");

$user_id = $_SESSION['user_id'] ?? ($_SESSION['user']['id'] ?? 0);

if (!$user_id) {
    echo "
    <div class='login-warning'>
        <h2>🔒 Login Required</h2>
        <p>Please login to view your orders.</p>
        <a href='login.php' class='btn-primary'>Login Now</a>
    </div>
    ";
    include("includes/footer.php");
    exit();
}

// Fetch orders
$stmt = $conn->prepare("
    SELECT id, total_amount, status, payment_mode, delivery_date, created_at 
    FROM orders 
    WHERE user_id=? 
    ORDER BY created_at DESC
");
$stmt->execute([$user_id]);
$orderSummary = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch order items
$stmt = $conn->prepare("
    SELECT 
        oi.order_id,
        oi.product_id,
        p.name AS product_name,
        p.image,
        p.description,
        oi.quantity,
        oi.price,
        (oi.quantity * oi.price) AS line_total
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    WHERE oi.order_id IN (
        SELECT id FROM orders WHERE user_id = ?
    )
    ORDER BY oi.order_id DESC
");

$stmt->execute([$user_id]);
$orderItems = $stmt->fetchAll(PDO::FETCH_ASSOC);

$productOrders = [];

foreach ($orderItems as $item) {
    $productOrders[$item['order_id']][] = $item;
}

// Product detail view
$detail = null;

if (isset($_GET['order_id']) && isset($_GET['product_id'])) {

    $orderId = (int) $_GET['order_id'];
    $productId = (int) $_GET['product_id'];

    $stmt = $conn->prepare("
        SELECT 
            o.id AS order_id,
            o.total_amount,
            o.status,
            o.payment_mode,
            o.delivery_date,
            o.created_at,

            oi.product_id,
            oi.quantity,
            oi.price,
            (oi.quantity * oi.price) AS line_total,

            p.name AS product_name,
            p.image,
            p.description,

            u.address

        FROM orders o

        JOIN order_items oi ON oi.order_id = o.id
        JOIN products p ON p.id = oi.product_id
        JOIN users u ON u.id = o.user_id

        WHERE 
            o.user_id = ?
            AND o.id = ?
            AND p.id = ?
    ");

    $stmt->execute([$user_id, $orderId, $productId]);

    $detail = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<style>

body{
    background:#f4f7fb;
    font-family:Arial, sans-serif;
}

/* PAGE TITLE */

.page-title{
    text-align:center;
    font-size:38px;
    margin:40px 0;
    color:#1e293b;
}

/* LOGIN MESSAGE */

.login-warning{
    width:450px;
    margin:80px auto;
    background:#fff;
    padding:40px;
    border-radius:18px;
    text-align:center;
    box-shadow:0 4px 18px rgba(0,0,0,0.08);
}

.login-warning h2{
    color:#e74c3c;
    margin-bottom:15px;
}

.login-warning p{
    color:#555;
    margin-bottom:25px;
}

.btn-primary{
    display:inline-block;
    padding:12px 24px;
    background:#2563eb;
    color:#fff;
    border-radius:10px;
    text-decoration:none;
    transition:0.3s;
}

.btn-primary:hover{
    background:#1d4ed8;
}

/* ORDER DETAIL PAGE */

.order-detail-card{
    width:90%;
    max-width:1200px;
    margin:30px auto;
    background:#fff;
    border-radius:18px;
    padding:30px;
    box-shadow:0 6px 18px rgba(0,0,0,0.08);
}

.order-header{
    margin-bottom:25px;
    border-bottom:1px solid #eee;
    padding-bottom:15px;
}

.order-header h3{
    color:#1e293b;
}

.order-detail-content{
    display:flex;
    flex-wrap:wrap;
    gap:30px;
}

.product-image-box{
    flex:1;
    min-width:280px;
}

.product-image-box img{
    width:100%;
    max-height:380px;
    object-fit:cover;
    border-radius:16px;
}

.product-info{
    flex:2;
    min-width:300px;
}

.product-info h2{
    margin-bottom:15px;
    color:#111827;
}

.product-info p{
    margin-bottom:14px;
    line-height:1.7;
    color:#444;
}

.badge{
    display:inline-block;
    padding:8px 16px;
    border-radius:20px;
    font-size:14px;
    font-weight:bold;
}

.badge-success{
    background:#dcfce7;
    color:#166534;
}

.back-btn{
    margin-top:20px;
    display:inline-block;
    padding:12px 20px;
    background:#2563eb;
    color:#fff;
    text-decoration:none;
    border-radius:10px;
}

.back-btn:hover{
    background:#1d4ed8;
}

/* ORDER LIST */

.orders-container{
    width:92%;
    max-width:1200px;
    margin:0 auto 50px;
}

.order-card{
    background:#fff;
    border-radius:18px;
    margin-bottom:30px;
    overflow:hidden;
    box-shadow:0 4px 15px rgba(0,0,0,0.08);
}

.order-top{
    background:linear-gradient(135deg,#2563eb,#1e40af);
    color:#fff;
    padding:18px 25px;
    display:flex;
    justify-content:space-between;
    flex-wrap:wrap;
}

.order-top h3{
    margin:0;
}

.order-top p{
    margin:5px 0 0;
    font-size:14px;
}

.order-table{
    width:100%;
    border-collapse:collapse;
}

.order-table th{
    background:#f8fafc;
    color:#334155;
    padding:15px;
    text-align:left;
    border-bottom:1px solid #e5e7eb;
}

.order-table td{
    padding:18px 15px;
    border-bottom:1px solid #f1f5f9;
}

.order-product{
    display:flex;
    align-items:center;
    gap:15px;
}

.order-product img{
    width:70px;
    height:70px;
    object-fit:cover;
    border-radius:12px;
}

.product-link{
    color:#2563eb;
    font-weight:bold;
    text-decoration:none;
}

.product-link:hover{
    text-decoration:underline;
}

.status{
    padding:6px 14px;
    border-radius:20px;
    font-size:13px;
    font-weight:bold;
}

.status-confirmed{
    background:#dcfce7;
    color:#166534;
}

/* EMPTY */

.empty-orders{
    width:500px;
    margin:80px auto;
    background:#fff;
    padding:40px;
    border-radius:18px;
    text-align:center;
    box-shadow:0 4px 18px rgba(0,0,0,0.08);
}

.empty-orders h2{
    color:#1e293b;
}

.empty-orders p{
    color:#666;
    margin-top:10px;
}

</style>

<h1 class="page-title">📦 My Orders</h1>

<?php if ($detail): ?>

<div class="order-detail-card">

    <div class="order-header">
        <h3>
            Order #<?= $detail['order_id'] ?>
        </h3>

        <span class="badge badge-success">
            <?= htmlspecialchars($detail['status']) ?>
        </span>
    </div>

    <div class="order-detail-content">

        <div class="product-image-box">
            <img 
                src="<?= htmlspecialchars($detail['image']) ?>" 
                alt="<?= htmlspecialchars($detail['product_name']) ?>"
            >
        </div>

        <div class="product-info">

            <h2>
                <?= htmlspecialchars($detail['product_name']) ?>
            </h2>

            <p>
                <?= nl2br(htmlspecialchars($detail['description'])) ?>
            </p>

            <p>
                <strong>Quantity:</strong>
                <?= $detail['quantity'] ?>
            </p>

            <p>
                <strong>Amount:</strong>
                ₹<?= number_format($detail['line_total'], 2) ?>
            </p>

            <p>
                <strong>Payment Mode:</strong>
                <?= htmlspecialchars($detail['payment_mode'] ?: 'N/A') ?>
            </p>

            <p>
                <strong>Delivery Date:</strong>
                <?= htmlspecialchars($detail['delivery_date'] ?: 'Pending') ?>
            </p>

            <p>
                <strong>Shipping Address:</strong><br>
                <?= nl2br(htmlspecialchars($detail['address'] ?: 'Address not set')) ?>
            </p>

            <p>
                <strong>Order Date:</strong>
                <?= htmlspecialchars($detail['created_at']) ?>
            </p>

            <a href="orders.php" class="back-btn">
                ← Back To Orders
            </a>

        </div>
    </div>
</div>

<?php endif; ?>

<?php if (!$detail && !empty($orderSummary)): ?>

<div class="orders-container">

<?php foreach ($orderSummary as $order): ?>

<div class="order-card">

    <div class="order-top">

        <div>
            <h3>
                Order #<?= $order['id'] ?>
            </h3>

            <p>
                Ordered on <?= htmlspecialchars($order['created_at']) ?>
            </p>
        </div>

        <div>
            <p>
                Total: <strong>₹<?= number_format($order['total_amount'], 2) ?></strong>
            </p>

            <span class="status status-confirmed">
                <?= htmlspecialchars($order['status']) ?>
            </span>
        </div>

    </div>

    <table class="order-table">

        <thead>
            <tr>
                <th>Product</th>
                <th>Quantity</th>
                <th>Price</th>
                <th>View</th>
            </tr>
        </thead>

        <tbody>

        <?php if (!empty($productOrders[$order['id']])): ?>

            <?php foreach ($productOrders[$order['id']] as $item): ?>

            <tr>

                <td>

                    <div class="order-product">

                        <img 
                            src="<?= htmlspecialchars($item['image']) ?>" 
                            alt="<?= htmlspecialchars($item['product_name']) ?>"
                        >

                        <div>
                            <strong>
                                <?= htmlspecialchars($item['product_name']) ?>
                            </strong>
                        </div>

                    </div>

                </td>

                <td>
                    <?= $item['quantity'] ?>
                </td>

                <td>
                    ₹<?= number_format($item['line_total'], 2) ?>
                </td>

                <td>

                    <a 
                        href="orders.php?order_id=<?= $order['id'] ?>&product_id=<?= $item['product_id'] ?>" 
                        class="product-link"
                    >
                        View Details
                    </a>

                </td>

            </tr>

            <?php endforeach; ?>

        <?php else: ?>

            <tr>
                <td colspan="4">
                    No products found in this order.
                </td>
            </tr>

        <?php endif; ?>

        </tbody>

    </table>

</div>

<?php endforeach; ?>

</div>

<?php elseif (!$detail): ?>

<div class="empty-orders">

    <h2>🛒 No Orders Yet</h2>

    <p>
        Add products to your cart and complete payment to see your orders here.
    </p>

    <a href="index.php" class="btn-primary" style="margin-top:20px;">
        Continue Shopping
    </a>

</div>

<?php endif; ?>

<?php include("includes/footer.php"); ?><?php
session_start();
include("includes/db.php");
include("includes/header.php");

$user_id = $_SESSION['user_id'] ?? ($_SESSION['user']['id'] ?? 0);

if (!$user_id) {
    echo "
    <div class='login-warning'>
        ❌ Please <a href='login.php'>Login</a> to view your orders.
    </div>
    ";

    include("includes/footer.php");
    exit();
}

// Fetch Orders
$stmt = $conn->prepare("
    SELECT 
        id,
        total_amount,
        status,
        payment_mode,
        delivery_date,
        created_at
    FROM orders
    WHERE user_id = ?
    ORDER BY created_at DESC
");

$stmt->execute([$user_id]);
$orderSummary = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch Order Items
$stmt = $conn->prepare("
    SELECT 
        oi.order_id,
        oi.product_id,
        p.name AS product_name,
        p.image,
        p.description,
        oi.quantity,
        oi.price,
        (oi.quantity * oi.price) AS line_total
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    WHERE oi.order_id IN (
        SELECT id FROM orders WHERE user_id = ?
    )
    ORDER BY oi.order_id DESC
");

$stmt->execute([$user_id]);
$orderItems = $stmt->fetchAll(PDO::FETCH_ASSOC);

$productOrders = [];

foreach ($orderItems as $item) {
    $productOrders[$item['order_id']][] = $item;
}

// Single Order Detail
$detail = null;

if (isset($_GET['order_id']) && isset($_GET['product_id'])) {

    $orderId = (int) $_GET['order_id'];
    $productId = (int) $_GET['product_id'];

    $stmt = $conn->prepare("
        SELECT 
            o.id AS order_id,
            o.total_amount,
            o.status,
            o.payment_mode,
            o.delivery_date,
            o.created_at,

            oi.product_id,
            oi.quantity,
            oi.price,
            (oi.quantity * oi.price) AS line_total,

            p.name AS product_name,
            p.image,
            p.description,

            u.address

        FROM orders o

        JOIN order_items oi 
            ON oi.order_id = o.id

        JOIN products p 
            ON p.id = oi.product_id

        JOIN users u 
            ON u.id = o.user_id

        WHERE 
            o.user_id = ?
            AND o.id = ?
            AND p.id = ?
    ");

    $stmt->execute([$user_id, $orderId, $productId]);
    $detail = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<style>

body{
    background:#f4f7fb;
    font-family:Arial, sans-serif;
}

.page-title{
    text-align:center;
    margin:40px 0;
    color:#2c3e50;
    font-size:38px;
    font-weight:bold;
}

.login-warning,
.empty-orders{
    width:80%;
    margin:40px auto;
    padding:20px;
    text-align:center;
    background:#fff3cd;
    color:#856404;
    border-radius:12px;
    font-size:18px;
    box-shadow:0 2px 10px rgba(0,0,0,0.08);
}

.orders-container{
    width:90%;
    max-width:1200px;
    margin:auto;
}

.order-card{
    background:#fff;
    border-radius:16px;
    margin-bottom:30px;
    overflow:hidden;
    box-shadow:0 4px 15px rgba(0,0,0,0.08);
}

.order-header{
    background:linear-gradient(135deg,#27ae60,#2ecc71);
    color:#fff;
    padding:20px;
    display:flex;
    justify-content:space-between;
    flex-wrap:wrap;
}

.order-header h3{
    margin:0;
    font-size:24px;
}

.order-info{
    margin-top:8px;
    font-size:15px;
}

.order-table{
    width:100%;
    border-collapse:collapse;
}

.order-table th{
    background:#f7fafc;
    padding:16px;
    text-align:left;
    color:#2c3e50;
    border-bottom:1px solid #ddd;
}

.order-table td{
    padding:16px;
    border-bottom:1px solid #eee;
    vertical-align:middle;
}

.order-table tr:hover{
    background:#fafafa;
}

.product-link{
    text-decoration:none;
    color:#2563eb;
    font-weight:bold;
}

.product-link:hover{
    color:#1d4ed8;
}

.status-badge{
    display:inline-block;
    padding:8px 14px;
    border-radius:20px;
    font-size:14px;
    font-weight:bold;
    background:#d1fae5;
    color:#065f46;
}

.detail-card{
    width:90%;
    max-width:1100px;
    margin:30px auto;
    background:#fff;
    border-radius:18px;
    overflow:hidden;
    box-shadow:0 4px 18px rgba(0,0,0,0.1);
}

.detail-header{
    background:linear-gradient(135deg,#3498db,#2980b9);
    color:#fff;
    padding:25px;
}

.detail-header h2{
    margin:0;
}

.detail-body{
    display:flex;
    flex-wrap:wrap;
    gap:30px;
    padding:30px;
}

.product-image{
    flex:1;
    min-width:280px;
}

.product-image img{
    width:100%;
    border-radius:16px;
    object-fit:cover;
    max-height:450px;
}

.product-details{
    flex:2;
    min-width:300px;
}

.product-details h3{
    margin-top:0;
    color:#2c3e50;
    font-size:30px;
}

.product-details p{
    color:#555;
    line-height:1.8;
    margin-bottom:15px;
}

.info-box{
    background:#f8fafc;
    padding:18px;
    border-radius:12px;
    margin-top:20px;
}

.info-box p{
    margin:10px 0;
}

.back-btn{
    display:inline-block;
    margin-top:20px;
    padding:12px 24px;
    background:#27ae60;
    color:#fff;
    text-decoration:none;
    border-radius:10px;
    transition:0.3s;
}

.back-btn:hover{
    background:#1e8449;
}

.price{
    color:#27ae60;
    font-size:24px;
    font-weight:bold;
}

@media(max-width:768px){

    .detail-body{
        flex-direction:column;
    }

    .order-header{
        flex-direction:column;
        gap:10px;
    }

    .order-table{
        display:block;
        overflow-x:auto;
    }
}
</style>

<h1 class="page-title">📦 My Orders</h1>

<?php if ($detail): ?>

<div class="detail-card">

    <div class="detail-header">
        <h2>
            📄 Order #<?= $detail['order_id'] ?>
        </h2>

        <p>
            Status:
            <span class="status-badge">
                <?= htmlspecialchars($detail['status']) ?>
            </span>
        </p>
    </div>

    <div class="detail-body">

        <div class="product-image">
            <img 
                src="<?= htmlspecialchars($detail['image']) ?>" 
                alt="<?= htmlspecialchars($detail['product_name']) ?>"
            >
        </div>

        <div class="product-details">

            <h3>
                <?= htmlspecialchars($detail['product_name']) ?>
            </h3>

            <p>
                <?= nl2br(htmlspecialchars($detail['description'])) ?>
            </p>

            <div class="info-box">

                <p class="price">
                    ₹<?= number_format($detail['line_total'], 2) ?>
                </p>

                <p>
                    <strong>Quantity:</strong>
                    <?= htmlspecialchars($detail['quantity']) ?>
                </p>

                <p>
                    <strong>Payment Mode:</strong>
                    <?= htmlspecialchars($detail['payment_mode'] ?: 'N/A') ?>
                </p>

                <p>
                    <strong>Delivery Date:</strong>
                    <?= htmlspecialchars($detail['delivery_date'] ?: 'Pending') ?>
                </p>

                <p>
                    <strong>Shipping Address:</strong><br>
                    <?= nl2br(htmlspecialchars($detail['address'] ?: 'Address not set')) ?>
                </p>

                <p>
                    <strong>Order Date:</strong>
                    <?= htmlspecialchars($detail['created_at']) ?>
                </p>

            </div>

            <a href="orders.php" class="back-btn">
                ⬅ Back To Orders
            </a>

        </div>

    </div>

</div>

<?php endif; ?>

<?php if (!$detail && !empty($orderSummary)): ?>

<div class="orders-container">

<?php foreach ($orderSummary as $order): ?>

<div class="order-card">

    <div class="order-header">

        <div>
            <h3>
                🧾 Order #<?= $order['id'] ?>
            </h3>

            <div class="order-info">
                Ordered on:
                <?= htmlspecialchars($order['created_at']) ?>
            </div>
        </div>

        <div>
            <p>
                <strong>Total:</strong>
                ₹<?= number_format($order['total_amount'], 2) ?>
            </p>

            <span class="status-badge">
                <?= htmlspecialchars($order['status']) ?>
            </span>
        </div>

    </div>

    <table class="order-table">

        <thead>
            <tr>
                <th>Product</th>
                <th>Quantity</th>
                <th>Price</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>

        <?php if (!empty($productOrders[$order['id']])): ?>

            <?php foreach ($productOrders[$order['id']] as $item): ?>

            <tr>

                <td>
                    <a 
                        href="orders.php?order_id=<?= $order['id'] ?>&product_id=<?= $item['product_id'] ?>" 
                        class="product-link"
                    >
                        <?= htmlspecialchars($item['product_name']) ?>
                    </a>
                </td>

                <td>
                    <?= htmlspecialchars($item['quantity']) ?>
                </td>

                <td>
                    ₹<?= number_format($item['line_total'], 2) ?>
                </td>

                <td>
                    <span class="status-badge">
                        <?= htmlspecialchars($order['status']) ?>
                    </span>
                </td>

            </tr>

            <?php endforeach; ?>

        <?php else: ?>

            <tr>
                <td colspan="4">
                    No products found.
                </td>
            </tr>

        <?php endif; ?>

        </tbody>

    </table>

</div>

<?php endforeach; ?>

</div>

<?php elseif (!$detail): ?>

<div class="empty-orders">

    <h2>🛒 No Orders Yet</h2>

    <p>
        Add products to your cart and complete payment
        to see your orders here.
    </p>

</div>

<?php endif; ?>

<?php include("includes/footer.php"); ?>