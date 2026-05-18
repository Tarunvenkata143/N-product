<?php
include("includes/db.php");

// Clear old products
$conn->exec("DELETE FROM products");

// Insert products with local image paths and separated categories
$conn->exec("INSERT INTO products(name,description,price,image,category) VALUES
-- Seeds & Nuts
('Organic Oats','High-fiber breakfast oats',250,'images/oats.jpg','seedsnuts'),
('Almonds','Rich in protein and healthy fats',600,'images/almonds.jpg','seedsnuts'),
('Chia Seeds','Superfood with omega-3 and fiber',450,'images/chia.jpg','seedsnuts'),
('Peanut Butter','Natural protein spread',350,'images/peanut.jpg','seedsnuts'),
('Honey','Natural sweetener with antioxidants',400,'images/honey.jpg','seedsnuts'),

-- Watches
('Smart Watch','Fitness tracking watch',2000,'images/watches.jpg','watches'),
('Fitness Band','Tracks steps, heart rate, and sleep',1500,'images/fitness watch.jpg','watches'),

-- Medicine
('Vitamin Tablets','Boost immunity and energy',450,'images/vitamins.jpg','medicine'),
('Green Tea','Boosts metabolism and immunity',300,'images/tea.jpg','medicine')
");

echo "✅ Products with local images added successfully, including Fitness Watch!";
?>
