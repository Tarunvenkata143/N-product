<?php
session_start();
include("includes/db.php");
include("includes/header.php");

// Category Filter
$cat = isset($_GET['cat']) ? $_GET['cat'] : null;

if ($cat) {
    $stmt = $conn->prepare("SELECT * FROM products WHERE category = ?");
    $stmt->execute([$cat]);
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
} else {
    $stmt = $conn->query("SELECT * FROM products");
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    background:#f4f7fb;
    font-family:Arial, sans-serif;
    color:#2c3e50;
}

/* HERO SECTION */

.hero-section{
    width:92%;
    max-width:1300px;
    margin:35px auto;
    background:
    linear-gradient(rgba(0,0,0,0.45),rgba(0,0,0,0.45)),
    url('https://images.unsplash.com/photo-1490645935967-10de6ba17061?q=80&w=1200&auto=format&fit=crop');
    background-size:cover;
    background-position:center;
    border-radius:28px;
    padding:90px 40px;
    text-align:center;
    color:white;
    box-shadow:0 8px 25px rgba(0,0,0,0.18);
}

.hero-section h1{
    font-size:60px;
    margin-bottom:20px;
}

.hero-section p{
    font-size:20px;
    max-width:700px;
    margin:auto;
    line-height:1.7;
}

/* CATEGORY BUTTONS */

.categories{
    width:92%;
    max-width:1200px;
    margin:0 auto 40px;
    display:flex;
    justify-content:center;
    flex-wrap:wrap;
    gap:18px;
}

.category-btn{
    background:white;
    padding:14px 26px;
    border-radius:40px;
    text-decoration:none;
    color:#2c3e50;
    font-weight:bold;
    transition:0.3s;
    box-shadow:0 4px 12px rgba(0,0,0,0.08);
}

.category-btn:hover{
    background:#27ae60;
    color:white;
    transform:translateY(-3px);
}

/* PRODUCTS GRID */

.products-container{
    width:92%;
    max-width:1350px;
    margin:auto;
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
    gap:30px;
    padding-bottom:60px;
}

/* PRODUCT CARD */

.product-card{
    background:white;
    border-radius:24px;
    overflow:hidden;
    transition:0.35s;
    box-shadow:0 5px 20px rgba(0,0,0,0.08);
    position:relative;
}

.product-card:hover{
    transform:translateY(-10px);
    box-shadow:0 12px 30px rgba(0,0,0,0.15);
}

/* IMAGE */

.product-image-container{
    position:relative;
    overflow:hidden;
}

.product-image{
    width:100%;
    height:260px;
    object-fit:cover;
    transition:0.4s;
}

.product-card:hover .product-image{
    transform:scale(1.08);
}

/* CATEGORY TAG */

.product-tag{
    position:absolute;
    top:15px;
    left:15px;
    background:#27ae60;
    color:white;
    padding:8px 16px;
    border-radius:20px;
    font-size:13px;
    font-weight:bold;
}

/* PRODUCT CONTENT */

.product-content{
    padding:24px;
}

.product-title{
    font-size:24px;
    margin-bottom:12px;
    color:#1f2937;
}

.product-description{
    color:#666;
    line-height:1.7;
    margin-bottom:22px;
    min-height:75px;
}

/* PRICE SECTION */

.price-row{
    display:flex;
    align-items:center;
    justify-content:space-between;
    margin-bottom:22px;
}

.product-price{
    font-size:28px;
    font-weight:bold;
    color:#27ae60;
}

.rating{
    color:#f39c12;
    font-size:16px;
}

/* BUTTONS */

.product-buttons{
    display:flex;
    gap:12px;
}

.add-cart-btn{
    flex:1;
    background:linear-gradient(135deg,#27ae60,#2ecc71);
    color:white;
    text-decoration:none;
    padding:14px;
    border-radius:14px;
    text-align:center;
    font-weight:bold;
    transition:0.3s;
}

.add-cart-btn:hover{
    background:linear-gradient(135deg,#1e8449,#27ae60);
}

.buy-btn{
    flex:1;
    background:#1f2937;
    color:white;
    text-decoration:none;
    padding:14px;
    border-radius:14px;
    text-align:center;
    font-weight:bold;
    transition:0.3s;
}

.buy-btn:hover{
    background:#111827;
}

/* EMPTY */

.empty-products{
    width:92%;
    max-width:900px;
    margin:60px auto;
    background:white;
    padding:50px;
    border-radius:24px;
    text-align:center;
    box-shadow:0 5px 20px rgba(0,0,0,0.08);
}

.empty-products h2{
    margin-bottom:18px;
    font-size:32px;
    color:#e74c3c;
}

.empty-products p{
    font-size:18px;
    color:#666;
}

/* FEATURES */

.features{
    width:92%;
    max-width:1300px;
    margin:0 auto 70px;
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:25px;
}

.feature-box{
    background:white;
    border-radius:20px;
    padding:35px 25px;
    text-align:center;
    box-shadow:0 5px 18px rgba(0,0,0,0.08);
    transition:0.3s;
}

.feature-box:hover{
    transform:translateY(-6px);
}

.feature-box h3{
    margin:15px 0;
    color:#27ae60;
}

.feature-box p{
    color:#666;
    line-height:1.7;
}

/* RESPONSIVE */

@media(max-width:768px){

    .hero-section{
        padding:70px 25px;
    }

    .hero-section h1{
        font-size:40px;
    }

    .hero-section p{
        font-size:17px;
    }

    .product-buttons{
        flex-direction:column;
    }

    .product-title{
        font-size:22px;
    }
}

</style>

<!-- HERO SECTION -->

<div class="hero-section">

    <h1>🌿 Nutrition Store</h1>

    <p>
        Explore healthy foods, premium supplements,
        watches, medicines and lifestyle essentials
        for a healthier and smarter life.
    </p>

</div>

<!-- CATEGORY NAVIGATION -->

<div class="categories">

    <a href="index.php?cat=seedsnuts" class="category-btn">
        🌰 Seeds & Nuts
    </a>

    <a href="index.php?cat=watches" class="category-btn">
        ⌚ Watches
    </a>

    <a href="index.php?cat=medicine" class="category-btn">
        💊 Medicine
    </a>

    <a href="index.php" class="category-btn">
        🛍 All Products
    </a>

</div>

<!-- PRODUCTS -->

<div class="products-container">

<?php if ($products && count($products) > 0): ?>

    <?php foreach ($products as $p): ?>

        <div class="product-card">

            <div class="product-image-container">

                <img
                    src="<?= htmlspecialchars($p['image']) ?>"
                    alt="<?= htmlspecialchars($p['name']) ?>"
                    class="product-image"
                >

                <div class="product-tag">
                    <?= htmlspecialchars($p['category']) ?>
                </div>

            </div>

            <div class="product-content">

                <h3 class="product-title">
                    <?= htmlspecialchars($p['name']) ?>
                </h3>

                <p class="product-description">
                    <?= htmlspecialchars($p['description']) ?>
                </p>

                <div class="price-row">

                    <div class="product-price">
                        ₹<?= htmlspecialchars($p['price']) ?>
                    </div>

                    <div class="rating">
                        ⭐⭐⭐⭐⭐
                    </div>

                </div>

                <div class="product-buttons">

                    <a
                        href="cart.php?action=add&id=<?= $p['id'] ?>"
                        class="add-cart-btn"
                    >
                        🛒 Add Cart
                    </a>

                    <a
                        href="cart.php?action=add&id=<?= $p['id'] ?>"
                        class="buy-btn"
                    >
                        ⚡ Buy Now
                    </a>

                </div>

            </div>

        </div>

    <?php endforeach; ?>

<?php else: ?>

    <div class="empty-products">

        <h2>❌ No Products Found</h2>

        <p>
            Please run <code>add_products.php</code>
            to insert products into the database.
        </p>

    </div>

<?php endif; ?>

</div>

<!-- FEATURES -->

<div class="features">

    <div class="feature-box">

        <h1>🚚</h1>

        <h3>Fast Delivery</h3>

        <p>
            Get your products delivered quickly
            and safely to your doorstep.
        </p>

    </div>

    <div class="feature-box">

        <h1>💯</h1>

        <h3>Premium Quality</h3>

        <p>
            We provide only trusted and
            high-quality nutrition products.
        </p>

    </div>

    <div class="feature-box">

        <h1>🔒</h1>

        <h3>Secure Payments</h3>

        <p>
            Your payment information is protected
            with secure checkout systems.
        </p>

    </div>

    <div class="feature-box">

        <h1>📞</h1>

        <h3>24/7 Support</h3>

        <p>
            Our support team is always ready
            to help you anytime.
        </p>

    </div>

</div>

<?php include("includes/footer.php"); ?>