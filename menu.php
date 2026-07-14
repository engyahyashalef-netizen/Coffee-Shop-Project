<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu | Cafe Shope</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    
<?php include 'header.php'; ?>


    <!-- Menu Section -->
    <section class="menu">
        <h1>Our Menu</h1>
        <div class="menu-container">

            <!-- Coffee -->
            <div class="menu-item">
                <img src="image/coffee1.jpg" alt="Espresso">
                <h3>Espresso</h3>
                <p>Strong and bold coffee shot.</p>
                <span><b>₹ 250<br></b></span>
                <button class="cart-btn" onclick="addToCart('Espresso', 250)">Add to Cart</button>
            </div>

            <div class="menu-item">
                <img src="image/coffee3.jpg" alt="Cappuccino">
                <h3>Cappuccino</h3>
                <p>Perfectly blended with steamed milk.</p>
                <span><b>₹ 350<br></b></span>
                <button class="cart-btn" onclick="addToCart('Cappuccino', 350)">Add to Cart</button>
            </div>

            <div class="menu-item">
                <img src="image/coffee2.jpg" alt="Latte">
                <h3>Latte</h3>
                <p>Silky smooth espresso with steamed milk.</p>
                <span><b>₹ 380<br></b></span>
                <button class="cart-btn" onclick="addToCart('Latte', 380)">Add to Cart</button>
            </div>

            <!-- Cakes & Pastries -->
            <div class="menu-item">
                <img src="image/cake.jpg" alt="Chocolate Cake">
                <h3>Chocolate Cake</h3>
                <p>Rich and moist chocolate delight.</p>
                <span><b>₹ 450<br></b></span>
                <button class="cart-btn" onclick="addToCart('Chocolate Cake', 450)">Add to Cart</button>
            </div>

            <div class="menu-item">
                <img src="image/pastry.jpg" alt="Strawberry Cheese Cake">
                <h3>Strawberry Cheese Cake</h3>
                <p>Soft and creamy strawberry treat.</p>
                <span><b>₹ 300<br></b></span>
                <button class="cart-btn" onclick="addToCart('Strawberry Pastry', 300)">Add to Cart</button>
            </div>

            <!-- Waffles & Croissants -->
            <div class="menu-item">
                <img src="image/waffle.jpg" alt="Belgian Waffles">
                <h3>Belgian Waffles</h3>
                <p>Crispy and golden brown with maple syrup.</p>
                <span><b>₹ 500<br></b></span>
                <button class="cart-btn" onclick="addToCart('Belgian Waffles', 500)">Add to Cart</button>
            </div>

            <div class="menu-item">
                <img src="image/croissant.jpg" alt="Butter Croissant">
                <h3>Butter Croissant</h3>
                <p>Flaky, buttery, and delicious.</p>
                <span><b>₹ 280<br></b></span>
                <button class="cart-btn" onclick="addToCart('Butter Croissant', 280)">Add to Cart</button>
            </div>

            <!-- Shakes & Beverages -->
            <div class="menu-item">
                <img src="image/shake.jpg" alt="Chocolate Shake">
                <h3>Chocolate Shake</h3>
                <p>Thick and creamy with real chocolate.</p>
                <span><b>₹ 400<br></b></span>
                <button class="cart-btn" onclick="addToCart('Chocolate Shake', 400)">Add to Cart</button>
            </div>

            <div class="menu-item">
                <img src="image/shake2.jpg" alt="Vanilla Smoothy">
                <h3>Vanilla Smoothy</h3>
                <p>Smooth and refreshing classic vanilla.</p>
                <span><b>₹ 350<br></b></span>
                <button class="cart-btn" onclick="addToCart('Vanilla Shake', 350)">Add to Cart</button>
            </div>

        </div>
    </section>

    <!-- Items in Cart Section -->
     <center>
    <section class="cart-section">
        <h2>Items in Cart</h2>
        <table id="cart-table">
            <tbody id="cart-items"></tbody>
        </table>
        <h3 id="total-price">Total: ₹ 0</h3>
        <!-- Order Now Button -->
    <button class="order-btn" onclick="proceedToOrder()">Order Now</button>

    </section>
    </center>

    <!-- Footer -->
    <?php include 'footer.php'; ?>

    <script src="script.js"></script>
</body>
</html>
