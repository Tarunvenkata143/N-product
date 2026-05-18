<?php
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>🌿 Nutrition Store</title>

    <link rel="stylesheet" href="assets/style.css">

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
    >

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body{
            font-family:Arial, sans-serif;
            background:#f4f7fb;
        }

        /* HEADER */

        header{
            width:100%;
            background:white;
            box-shadow:0 3px 12px rgba(0,0,0,0.08);
            position:sticky;
            top:0;
            z-index:1000;
        }

        /* TOP NAV */

        .navbar{
            width:92%;
            max-width:1400px;
            margin:auto;
            display:flex;
            align-items:center;
            justify-content:space-between;
            padding:18px 0;
            gap:20px;
        }

        /* LOGO */

        .logo{
            display:flex;
            align-items:center;
            gap:10px;
            text-decoration:none;
        }

        .logo h2{
            color:#27ae60;
            font-size:30px;
        }

        .logo span{
            color:#2c3e50;
            font-size:24px;
            font-weight:bold;
        }

        /* NAV LINKS */

        nav{
            display:flex;
            align-items:center;
            gap:18px;
            flex-wrap:wrap;
        }

        nav a{
            text-decoration:none;
            color:#2c3e50;
            font-weight:bold;
            padding:10px 16px;
            border-radius:10px;
            transition:0.3s;
        }

        nav a:hover{
            background:#27ae60;
            color:white;
        }

        /* SEARCH BAR */

        .search-container{
            position:relative;
            width:300px;
        }

        .search-input{
            width:100%;
            padding:14px 18px;
            border:none;
            outline:none;
            border-radius:40px;
            background:#f1f3f6;
            font-size:15px;
            box-shadow:inset 0 2px 5px rgba(0,0,0,0.05);
        }

        .search-input:focus{
            background:white;
            border:2px solid #27ae60;
        }

        /* SEARCH SUGGESTIONS */

        .suggestions-box{
            position:absolute;
            top:55px;
            left:0;
            width:100%;
            background:white;
            border-radius:14px;
            overflow:hidden;
            box-shadow:0 5px 18px rgba(0,0,0,0.12);
            display:none;
        }

        .suggestions-box div{
            padding:14px 16px;
            cursor:pointer;
            transition:0.3s;
        }

        .suggestions-box div:hover{
            background:#f4f7fb;
        }

        /* MAIN */

        main{
            min-height:80vh;
            padding-bottom:50px;
        }

        /* MOBILE MENU */

        .mobile-menu{
            display:none;
            font-size:24px;
            cursor:pointer;
            color:#2c3e50;
        }

        /* RESPONSIVE */

        @media(max-width:992px){

            .navbar{
                flex-direction:column;
                align-items:flex-start;
            }

            nav{
                width:100%;
                justify-content:center;
            }

            .search-container{
                width:100%;
            }
        }

        @media(max-width:600px){

            nav{
                gap:10px;
            }

            nav a{
                font-size:14px;
                padding:8px 12px;
            }

            .logo h2{
                font-size:24px;
            }

            .logo span{
                font-size:20px;
            }
        }

    </style>

</head>

<body>

<header>

    <div class="navbar">

        <!-- LOGO -->

        <a href="index.php" class="logo">

            <h2>🌿</h2>

            <span>Nutrition Store</span>

        </a>

        <!-- NAVIGATION -->

        <nav>

            <a href="index.php">
                <i class="fa-solid fa-house"></i> Home
            </a>

            <a href="cart.php">
                <i class="fa-solid fa-cart-shopping"></i> Cart
            </a>

            <a href="orders.php">
                <i class="fa-solid fa-box"></i> Orders
            </a>

            <a href="profile.php">
                <i class="fa-solid fa-user"></i> Profile
            </a>

            <a href="diet.php">
                <i class="fa-solid fa-heart-pulse"></i> Diet Planner
            </a>

            <?php if (isset($_SESSION['user'])): ?>

                <a href="logout.php">
                    <i class="fa-solid fa-right-from-bracket"></i> Logout
                </a>

            <?php else: ?>

                <a href="login.php">
                    <i class="fa-solid fa-right-to-bracket"></i> Login
                </a>

                <a href="register.php">
                    <i class="fa-solid fa-user-plus"></i> Register
                </a>

            <?php endif; ?>

        </nav>

        <!-- SEARCH -->

        <div class="search-container">

            <input
                type="text"
                id="productSearch"
                class="search-input"
                placeholder="🔍 Search products..."
                autocomplete="off"
            >

            <div id="suggestionsBox" class="suggestions-box"></div>

        </div>

    </div>

</header>

<main>

<script>

const searchInput = document.getElementById("productSearch");
const suggestionsBox = document.getElementById("suggestionsBox");

searchInput.addEventListener("keyup", function(){

    let query = this.value.trim();

    if(query.length > 0){

        suggestionsBox.style.display = "block";

        suggestionsBox.innerHTML = `
            <div>Search Result for "${query}"</div>
        `;

    }else{

        suggestionsBox.style.display = "none";

    }

});

</script>