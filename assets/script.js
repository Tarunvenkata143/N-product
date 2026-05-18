// // Simple interactivity for Nutristore

// // Highlight nav link on click
// document.querySelectorAll("header nav a").forEach(link => {
//   link.addEventListener("click", () => {
//     document.querySelectorAll("header nav a").forEach(l => l.classList.remove("active"));
//     link.classList.add("active");
//   });
// });

// // Add animation to product cards
// document.querySelectorAll(".product-card").forEach(card => {
//   card.addEventListener("mouseenter", () => {
//     card.style.boxShadow = "0 4px 12px rgba(0,0,0,0.2)";
//   });
//   card.addEventListener("mouseleave", () => {
//     card.style.boxShadow = "none";
//   });
// });

// // Product Search Autocomplete
// const searchInput = document.getElementById("productSearch");
// const suggestionsBox = document.getElementById("suggestionsBox");

// if (searchInput) {
//   searchInput.addEventListener("input", async function() {
//     const query = this.value.trim();
    
//     if (query.length < 1) {
//       suggestionsBox.innerHTML = "";
//       suggestionsBox.classList.remove("active");
//       return;
//     }

//     try {
//       const response = await fetch(`search.php?q=${encodeURIComponent(query)}`);
//       const results = await response.json();
      
//       if (results.length === 0) {
//         suggestionsBox.innerHTML = '<div class="suggestion-item">No products found</div>';
//         suggestionsBox.classList.add("active");
//         return;
//       }

//       suggestionsBox.innerHTML = results.map(product => `
//         <div class="suggestion-item" onclick="selectProduct('${product.name}', ${product.id})">
//           ${product.name}
//         </div>
//       `).join('');
      
//       suggestionsBox.classList.add("active");
//     } catch (error) {
//       console.error("Search error:", error);
//     }
//   });

//   // Hide suggestions when clicking outside
//   document.addEventListener("click", function(event) {
//     if (event.target !== searchInput && event.target !== suggestionsBox) {
//       suggestionsBox.classList.remove("active");
//     }
//   });
// }

// // Select product from suggestions
// function selectProduct(productName, productId) {
//   const searchInput = document.getElementById("productSearch");
//   searchInput.value = productName;
  
//   const suggestionsBox = document.getElementById("suggestionsBox");
//   suggestionsBox.classList.remove("active");
  
//   // Navigate to the product in cart
//   window.location.href = `cart.php?action=add&id=${productId}`;
// }

// ===============================
// 🌿 Nutrition Store Script
// ===============================

// ===============================
// ACTIVE NAVIGATION LINK
// ===============================

const navLinks = document.querySelectorAll("header nav a");

navLinks.forEach(link => {

    link.addEventListener("click", () => {

        navLinks.forEach(l => {
            l.classList.remove("active");
        });

        link.classList.add("active");

    });

});

// ===============================
// PRODUCT CARD HOVER EFFECT
// ===============================

const productCards = document.querySelectorAll(".product-card");

productCards.forEach(card => {

    card.addEventListener("mouseenter", () => {

        card.style.transform = "translateY(-8px)";
        card.style.boxShadow = "0 10px 25px rgba(0,0,0,0.15)";
        card.style.transition = "0.3s ease";

    });

    card.addEventListener("mouseleave", () => {

        card.style.transform = "translateY(0px)";
        card.style.boxShadow = "0 4px 12px rgba(0,0,0,0.08)";

    });

});

// ===============================
// SEARCH AUTOCOMPLETE
// ===============================

const searchInput = document.getElementById("productSearch");
const suggestionsBox = document.getElementById("suggestionsBox");

if (searchInput) {

    searchInput.addEventListener("input", async function () {

        const query = this.value.trim();

        // Hide suggestions if empty
        if (query.length < 1) {

            suggestionsBox.innerHTML = "";
            suggestionsBox.style.display = "none";

            return;
        }

        try {

            const response = await fetch(
                `search.php?q=${encodeURIComponent(query)}`
            );

            const results = await response.json();

            // No products found
            if (results.length === 0) {

                suggestionsBox.innerHTML = `
                    <div class="suggestion-item no-result">
                        ❌ No products found
                    </div>
                `;

                suggestionsBox.style.display = "block";

                return;
            }

            // Display products
            suggestionsBox.innerHTML = results.map(product => `

                <div 
                    class="suggestion-item"
                    onclick="selectProduct(
                        '${product.name.replace(/'/g, "\\'")}',
                        ${product.id}
                    )"
                >

                    <div class="suggestion-content">

                        <img 
                            src="${product.image}" 
                            alt="${product.name}"
                            class="suggestion-image"
                        >

                        <div>

                            <div class="suggestion-name">
                                ${product.name}
                            </div>

                            <div class="suggestion-price">
                                ₹${product.price}
                            </div>

                        </div>

                    </div>

                </div>

            `).join("");

            suggestionsBox.style.display = "block";

        } catch (error) {

            console.error("Search Error:", error);

            suggestionsBox.innerHTML = `
                <div class="suggestion-item no-result">
                    ⚠️ Something went wrong
                </div>
            `;

            suggestionsBox.style.display = "block";
        }

    });

    // Hide Suggestions on Outside Click
    document.addEventListener("click", function (event) {

        if (
            !searchInput.contains(event.target) &&
            !suggestionsBox.contains(event.target)
        ) {

            suggestionsBox.style.display = "none";

        }

    });

}

// ===============================
// SELECT PRODUCT
// ===============================

function selectProduct(productName, productId) {

    searchInput.value = productName;

    suggestionsBox.style.display = "none";

    // Redirect to Add Cart
    window.location.href = `cart.php?action=add&id=${productId}`;

}

// ===============================
// SMOOTH SCROLL EFFECT
// ===============================

document.querySelectorAll('a[href^="#"]').forEach(anchor => {

    anchor.addEventListener("click", function (e) {

        e.preventDefault();

        const target = document.querySelector(
            this.getAttribute("href")
        );

        if (target) {

            target.scrollIntoView({
                behavior: "smooth"
            });

        }

    });

});

// ===============================
// BUTTON CLICK ANIMATION
// ===============================

const buttons = document.querySelectorAll(
    ".add-cart-btn, .button-green, .button"
);

buttons.forEach(button => {

    button.addEventListener("click", function () {

        this.style.transform = "scale(0.96)";

        setTimeout(() => {

            this.style.transform = "scale(1)";

        }, 120);

    });

});

// ===============================
// PAGE LOADING ANIMATION
// ===============================

window.addEventListener("load", () => {

    document.body.style.opacity = "1";

});

// Initial Fade
document.body.style.opacity = "0";
document.body.style.transition = "opacity 0.4s ease";