<?php
session_start();
include("includes/db.php");
include("includes/header.php");

$user_id = $_SESSION['user_id'] ?? 0;

if ($user_id) {
    $stmt = $conn->prepare("SELECT SUM(p.price * c.quantity) AS total 
                            FROM cart c JOIN products p ON c.product_id = p.id 
                            WHERE c.user_id=?");
    $stmt->execute([$user_id]);
    $total = $stmt->fetchColumn();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $stmt = $conn->prepare("INSERT INTO orders(user_id,total_amount) VALUES(?,?)");
        $stmt->execute([$user_id, $total]);
        $conn->exec("DELETE FROM cart WHERE user_id=$user_id");
        echo "<p class='success-msg'>✅ Order placed successfully!</p>";
    }
} else {
    echo "<p class='error-msg'>❌ Please <a href='login.php'>login</a> to checkout.</p>";
}
?>

<?php if ($user_id && $total): ?>
<h2>💳 Checkout</h2>
<p>Total Amount: ₹<?= $total ?></p>
<form method="post">
  <button type="submit">Place Order</button>
</form>
<?php endif; ?>

<?php include("includes/footer.php"); ?>
