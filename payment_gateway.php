<?php
session_start();
include("includes/db.php");
include("includes/header.php");

$user_id = $_SESSION['user_id'] ?? ($_SESSION['user']['id'] ?? 0);

if (!$user_id) {
    echo "<p style='color:red;text-align:center;'>❌ Please <a href='login.php'>login</a> before proceeding to payment.</p>";
    include("includes/footer.php");
    exit();
}

// Check if cart exists
if (empty($_SESSION['cart'])) {
    echo "<p style='color:red;text-align:center;'>🛒 Your cart is empty. Please add items before proceeding to payment.</p>";
    include("includes/footer.php");
    exit();
}

// Calculate total
$total = 0;
foreach ($_SESSION['cart'] as $id => $item) {
    $total += $item['price'] * $item['quantity'];
}

// Save order in database (basic example)
$created_at = date('Y-m-d H:i:s');
$paymentMode = 'Online Payment';
$deliveryDate = date('Y-m-d', strtotime('+5 days'));
$stmt = $conn->prepare("INSERT INTO orders (user_id, total_amount, status, payment_mode, delivery_date, created_at) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->execute([$user_id, $total, 'Pending', $paymentMode, $deliveryDate, $created_at]);
$order_id = $conn->lastInsertId();

// Save product-level details
foreach ($_SESSION['cart'] as $id => $item) {
    $stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
    $stmt->execute([$order_id, $id, $item['quantity'], $item['price']]);
}

// Clear cart after saving
$_SESSION['cart'] = [];

echo "<h2 class='page-title'>💳 Payment Gateway</h2>";
echo "<p style='text-align:center;'>✅ Order #{$order_id} created successfully!</p>";
echo "<p style='text-align:center;'>Total Amount: ₹{$total}</p>";
echo "<p style='text-align:center;'><a href='orders.php' class='button-green' style='padding:10px 18px; border-radius:8px; display:inline-block; text-decoration:none;'>Go to My Orders</a></p>";
echo "<p style='text-align:center;'>Redirecting to your orders page...</p>";

echo "<script>
        setTimeout(function() {
            window.location.href = 'orders.php';
        }, 3000);
      </script>";

include("includes/footer.php");
?>
