<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="keywords" content="pet-clinic, pet-care">
    <title>Pet products</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        /* Navigation Bar */
        nav ul {
            list-style-type: none;
            text-align: center;
            background-color: #333;
            padding: 15px 0;
            margin: 0;
        }

        nav li {
            display: inline-block;
            margin: 0 20px;
        }

        nav a {
            color: white;
            font-size: 16px;
            font-weight: bold;
            text-decoration: none;
            padding: 10px 20px;
        }

        nav a:hover {
            background-color: pink;
            color: black;
        }

        nav a:visited {
            color: yellow;
        }

        nav a:active {
            color: red;
            background-color: white;
        }

        /* Hero Section */
        header {
            background-image: url('img/hero-banner.jpg');
            background-size: cover;
            background-position: center;
            height: 750px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            font-family: cursive;
        }

        header h1 {
            font-size: 80px;
            color: azure;
            text-shadow: 2px 2px 10px rgba(0, 0, 0, 0.5);
        }

        /* Categories Section */
        .categories-section {
            display: flex;
            justify-content: space-around;
            padding: 40px 20px;
            background-color: #f8f8f8;
            text-align: center;
        }

        .category-item {
            width: 30%;
            padding: 20px;
            margin: 10px;
            background-color: #fff;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
            transition: transform 0.3s ease;
        }

        .category-item:hover {
            transform: scale(1.05);
        }

        .category-item img {
            width: 100%;
            height: auto;
            border-radius: 10px;
        }

        .category-item h2 {
            margin-top: 15px;
            color: darkblue;
            font-size: 24px;
            font-family: cursive;
        }

        /* Product Sections */
        .product-section {
            padding: 40px 20px;
            background-color: lemonchiffon;
        }

        .product-section h3 {
            font-family: cursive;
            text-align: center;
            color: darkblue;
            font-size: 36px;
            margin-bottom: 20px;
        }

        .product-items {
            display: flex;
            justify-content: space-around;
            flex-wrap: wrap;
            gap: 20px;
        }

        .product-item {
            width: 20%;
            background-color: white;
            padding: 20px;
            text-align: center;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
            transition: transform 0.3s ease;
        }

        .product-item:hover {
            transform: scale(1.05);
        }

        .product-item img {
            width: 100%;
            height: auto;
            border-radius: 10px;
        }

        .product-item h3 {
            font-size: 18px;
            color: darkgreen;
            margin-top: 15px;
        }

        /* Order Section */
        .order-section {
            width: 100%;
            background-color: crimson;
            color: white;
            text-align: center;
            padding: 50px 20px;
        }

        .order-section h1 {
            font-size: 30px;
            margin-bottom: 20px;
        }

        .order-section button {
            background-color: white;
            color: crimson;
            border: none;
            padding: 15px 40px;
            font-size: 18px;
            cursor: pointer;
            border-radius: 30px;
            transition: all 0.3s ease;
        }

        .order-section button:hover {
            background-color: #f8f8f8;
        }

        /* Footer Section */
        footer {
            background-color: #333;
            color: white;
            text-align: center;
            padding: 20px;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .category-item, .product-item {
                width: 100%;
                margin: 10px 0;
            }

            header h1 {
                font-size: 50px;
            }
        }
    </style>
</head>
<body>

<!-- Navigation Bar -->
<nav>
    <ul>
        <li><a href="page2.php">Home</a></li>
        <li><a href="page4.php" target="_blank">Pet Adoption</a></li>
        <li><a href="petclinic.php" target="_blank">Pet Clinic</a></li>
        <li><a href="service.php" target="_blank">Services</a></li>
        <li><a href="products.php" target="_blank">Products</a></li>
        <li><a href="contact.php" target="_blank">Contact</a></li>
        <li><a href="review.php" target="_blank">Reviews</a></li>
        <li><a href="admin1.php" target="_blank">Admin Page</a></li>
    </ul>
</nav>

<!-- Hero Section -->
<header>
    <h1>Our Pet Products</h1>
</header>

<!-- Categories Section -->
<div class="categories-section">
    <div class="category-item">
        <img src="img/cloth.jpg" alt="Clothing">
        <h2>Clothing</h2>
    </div>
    <div class="category-item">
        <img src="img/supp.jpg" alt="Pet Accessories">
        <h2>Pet Accessories</h2>
    </div>
    <div class="category-item">
        <img src="img/food.jpg" alt="Pet Food">
        <h2>Pet Food</h2>
    </div>
</div>

<!-- Product Section: Clothing -->
<div class="product-section">
    <h3>Clothing</h3>
    <div class="product-items">
        <div class="product-item">
            <img src="img/cloth2.jpg" alt="Clothing 1">
            <h3>RS 500</h3>
            <form action="cart.php" method="post">
        <input type="hidden" name="product_name" value="Clothing 1">
        <input type="hidden" name="product_price" value="500">
        <input type="hidden" name="product_image" value="img/cloth2.jpg"> 
        <button type="submit">Add to Cart</button>
    </form>
        </div>
        <div class="product-item">
            <img src="img/cloth3.jpg" alt="Clothing 2">
            <h3>RS 1500</h3>
            <form action="cart.php" method="post">
        <input type="hidden" name="product_name" value="Clothing 2">
        <input type="hidden" name="product_price" value="1500">
        <input type="hidden" name="product_image" value="img/cloth3.jpg"> 
        <button type="submit">Add to Cart</button>
    </form>
        </div>
        <div class="product-item">
            <img src="img/cloth4.jpg" alt="Clothing 3">
            <h3>RS 700</h3>
            <form action="cart.php" method="post">
        <input type="hidden" name="product_name" value="Clothing 3">
        <input type="hidden" name="product_price" value="700">
        <input type="hidden" name="product_image" value="img/cloth4.jpg"> 
        <button type="submit">Add to Cart</button>
    </form>
        </div>
        <div class="product-item">
            <img src="img/cloth5.jpg" alt="Clothing 4">
            <h3>RS 1100</h3>
            <form action="cart.php" method="post">
        <input type="hidden" name="product_name" value="Clothing 4">
        <input type="hidden" name="product_price" value="1100">
        <input type="hidden" name="product_image" value="img/cloth5.jpg"> 
        <button type="submit">Add to Cart</button>
    </form>
        </div>
    </div>
</div>

<!-- Product Section: Pet Accessories -->
<div class="product-section">
    <h3>Pet Accessories</h3>
    <div class="product-items">
        <div class="product-item">
            <img src="img/supp1.jpg" alt="Accessory 1">
            <h3>RS 2200</h3>
            <form action="cart.php" method="post">
        <input type="hidden" name="product_name" value="Accessory 1">
        <input type="hidden" name="product_price" value="2200">
        <input type="hidden" name="product_image" value="img/supp1.jpg"> 
        <button type="submit">Add to Cart</button>
    </form>
        </div>
        <div class="product-item">
            <img src="img/supp2.jpg" alt="Accessory 2">
            <h3>RS 1500</h3>
            <form action="cart.php" method="post">
        <input type="hidden" name="product_name" value="Accessory 2">
        <input type="hidden" name="product_price" value="1500">
        <input type="hidden" name="product_image" value="img/supp2.jpg"> 
        <button type="submit">Add to Cart</button>
    </form>
        </div>
        <div class="product-item">
            <img src="img/supp3.jpg" alt="Accessory 3">
            <h3>RS 3500</h3>
            <form action="cart.php" method="post">
        <input type="hidden" name="product_name" value="Accessory 3">
        <input type="hidden" name="product_price" value="3500">
        <input type="hidden" name="product_image" value="img/supp3.jpg"> 
        <button type="submit">Add to Cart</button>
    </form>
        </div>
        <div class="product-item">
            <img src="img/supp4.jpg" alt="Accessory 4">
            <h3>RS 500</h3>
            <form action="cart.php" method="post">
        <input type="hidden" name="product_name" value="Accessory 4">
        <input type="hidden" name="product_price" value="500">
        <input type="hidden" name="product_image" value="img/supp4.jpg"> 
        <button type="submit">Add to Cart</button>
    </form>
        </div>
    </div>
</div>

<!-- Product Section: Pet Food -->
<div class="product-section">
    <h3>Pet Food</h3>
    <div class="product-items">
        <div class="product-item">
            <img src="img/product-8_0.jpg" alt="Food 1">
            <h3>RS 700</h3>
            <form action="cart.php" method="post">
        <input type="hidden" name="product_name" value="Food 1">
        <input type="hidden" name="product_price" value="700">
        <input type="hidden" name="product_image" value="img/product-8_0.jpg"> 
        <button type="submit">Add to Cart</button>
    </form>
        </div>
        <div class="product-item">
            <img src="img/product-4.jpg" alt="Food 2">
            <h3>RS 100</h3>
            <form action="cart.php" method="post">
        <input type="hidden" name="product_name" value="Food 2">
        <input type="hidden" name="product_price" value="100">
        <input type="hidden" name="product_image" value="img/product-4.jpg"> 
        <button type="submit">Add to Cart</button>
    </form>
        </div>
        <div class="product-item">
            <img src="img/product-6_0.jpg" alt="Food 3">
            <h3>RS 1440</h3>
            <form action="cart.php" method="post">
        <input type="hidden" name="product_name" value="Food 3">
        <input type="hidden" name="product_price" value="1440">
        <input type="hidden" name="product_image" value="img/product-6_0.jpg"> 
        <button type="submit">Add to Cart</button>
    </form>
        </div>
        <div class="product-item">
            <img src="img/product-3.jpg" alt="Food 4">
            <h3>RS 590</h3>
            <form action="cart.php" method="post">
        <input type="hidden" name="product_name" value="Food 4">
        <input type="hidden" name="product_price" value="590">
        <input type="hidden" name="product_image" value="img/product-3.jpg"> 
        <button type="submit">Add to Cart</button>
    </form>
        </div>
    </div>
</div>

<!-- Order Section -->
<div class="order-section">
    <h1> Contact Us Now or Visit Our Store</h1>
    <button><a href="contact.php" >contact</a></button>
    <!-- Contact Information Section -->
    <section>
        <h2>address</h2>
        <p>Feel free to get in touch with us for any inquiries or appointments.</p>
        <address>
            <p><strong>Pet Shop & Clinic</strong></p>
            <p>132 Main Street</p>
            <p>Ahemdabad, Gujrat</p>
            <p>Phone: (3773674727921)</p>
            <p>Email: <a href="mailto:petcare@gmail.com">petcare@gmail.com</a></p>
        </address>
    </section>
</div>

<!-- Footer Section -->
<footer>
    <p>&copy; 2024 Pet Clinic. All Rights Reserved.</p>
</footer>

</body>
</html>
