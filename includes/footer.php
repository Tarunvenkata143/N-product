</main>

<style>

footer{
    background:linear-gradient(135deg,#1e293b,#0f172a);
    color:white;
    margin-top:60px;
    padding:50px 20px 20px;
    font-family:Arial, sans-serif;
}

.footer-container{
    width:90%;
    max-width:1200px;
    margin:auto;
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:35px;
    padding-bottom:30px;
}

.footer-box h3{
    margin-bottom:18px;
    font-size:24px;
    color:#2ecc71;
}

.footer-box p,
.footer-box a{
    color:#d1d5db;
    line-height:1.8;
    text-decoration:none;
    font-size:15px;
}

.footer-box a:hover{
    color:#2ecc71;
}

.footer-links{
    display:flex;
    flex-direction:column;
}

.social-icons{
    display:flex;
    gap:15px;
    margin-top:15px;
}

.social-icons a{
    width:42px;
    height:42px;
    display:flex;
    align-items:center;
    justify-content:center;
    border-radius:50%;
    background:#1f2937;
    transition:0.3s;
    font-size:18px;
}

.social-icons a:hover{
    background:#2ecc71;
    transform:translateY(-3px);
}

.footer-bottom{
    border-top:1px solid rgba(255,255,255,0.1);
    padding-top:18px;
    text-align:center;
    color:#9ca3af;
    font-size:14px;
}

@media(max-width:768px){

    footer{
        text-align:center;
    }

    .social-icons{
        justify-content:center;
    }
}

</style>

<footer>

    <div class="footer-container">

        <!-- About -->
        <div class="footer-box">

            <h3>🌿 Nutrition Store</h3>

            <p>
                Your trusted online store for healthy foods,
                nutrition products, premium watches,
                and wellness essentials.
            </p>

            <div class="social-icons">

                <a href="#">🌐</a>
                <a href="#">📘</a>
                <a href="#">📸</a>
                <a href="#">▶</a>

            </div>

        </div>

        <!-- Quick Links -->
        <div class="footer-box">

            <h3>🔗 Quick Links</h3>

            <div class="footer-links">

                <a href="index.php">Home</a>
                <a href="cart.php">Cart</a>
                <a href="orders.php">Orders</a>
                <a href="profile.php">Profile</a>
                <a href="login.php">Login</a>

            </div>

        </div>

        <!-- Categories -->
        <div class="footer-box">

            <h3>🛍 Categories</h3>

            <div class="footer-links">

                <a href="index.php?cat=seedsnuts">
                    Seeds & Nuts
                </a>

                <a href="index.php?cat=watches">
                    Watches
                </a>

                <a href="index.php?cat=medicine">
                    Medicine
                </a>

                <a href="index.php">
                    All Products
                </a>

            </div>

        </div>

        <!-- Contact -->
        <div class="footer-box">

            <h3>📞 Contact</h3>

            <p>📍 Vizag, India</p>

            <p>📧 teju@nutritionstore.com</p>

            <p>📱 +91 9xxxxxxxxx</p>

        </div>

    </div>

    <!-- Bottom -->
    <div class="footer-bottom">

        © 2026 Nutrition Store | Designed for Healthy Living ❤️

    </div>

</footer>

<script src="assets/script.js"></script>

</body>
</html>