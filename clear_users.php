<?php
// Clear all users from database
try {
    $conn = new PDO("sqlite:" . __DIR__ . "/nutrition_store.db");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Delete all users
    $conn->exec("DELETE FROM users");
    
    echo "✅ All user registrations and login data cleared successfully!";
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>
