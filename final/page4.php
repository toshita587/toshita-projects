<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="keywords" content="pet-clinic, pet-care, pet-adoption">
    <title> Pet Adoption</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #faf3e0;
        }

        /* Navigation bar */
        .bar {
            background-color: #333;
            padding: 15px 0;
        }

        nav ul {
            list-style-type: none;
            text-align: center;
        }

        nav li {
            display: inline;
            margin: 0 15px;
        }

        nav a {
            color: white;
            font-size: 16px;
            font-weight: bold;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        nav a:hover {
            color: black;
            background-color: #f5a623;
            padding: 5px 10px;
            border-radius: 5px;
        }

        /* Hero Section */
        .hero {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background-color: #f5a623;
        }

        .hero img {
            width: 30%;
        }

        .hero h1 {
            font-size: 3rem;
            color: white;
            font-family: 'Cursive';
            margin-left: 20px;
        }

        /* Content Sections */
        .content {
            display: flex;
            flex-wrap: wrap;
            padding: 20px;
        }

        .content div {
            flex: 1;
            margin: 10px;
            text-align: center;
        }

        .content img {
            width: 100%;
            max-width: 300px;
            border-radius: 10px;
        }

        .content h1, .content h2 {
            color: #f5a623;
            font-family: 'Cursive';
        }

        .content p {
            margin: 10px 0;
        }

        /* Pet Section */
        .pets {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-evenly;
            padding: 20px;
        }

        .pet-card {
            background-color: white;
            width: 250px;
            margin: 15px;
            padding: 15px;
            border: 1px solid #ccc;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }

        .pet-card:hover {
            transform: translateY(-5px);
            box-shadow: 0px 6px 12px rgba(0, 0, 0, 0.2);
        }

        .pet-card img {
            width: 100%;
            height: auto;
            border-radius: 10px;
        }

        .pet-card h2 {
            margin: 10px 0;
            font-size: 18px;
        }

        .pet-card button {
            padding: 10px 20px;
            background-color: #f5a623;
            color: white;
            font-size: 16px;
            font-weight: bold;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .pet-card button:hover {
            background-color: #333;
        }

        /* Add More Animals Button */
        .add-more {
            text-align: center;
            margin: 30px 0;
        }

        .add-more button {
            padding: 15px 30px;
            background-color: #f5a623;
            color: white;
            font-size: 18px;
            font-weight: bold;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .add-more button:hover {
            background-color: #333;
            color: white;
        }

        /* Footer Section */
        footer {
            background-color: #333;
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <!-- Navigation Bar -->
    <div class="bar">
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
    </div>

    <!-- Hero Section -->
    <div class="hero">
        <img src="img/service-image.png" alt="Pet Shop">
        <h1>Pet Adoption</h1>
    </div>

    <!-- Content Section -->
    <div class="content">
        <div>
            <img src="img/images (4).jpg" alt="Pet Adoption">
        </div>
        <div>
            <h1>Find Your New Best Friend</h1>
            <p>Pets are the most loyal friends and the best company. Adopt a pet today to have a companion by your side in both highs and lows.</p>
        </div>
    </div>

    <!-- Pet Section -->
    <h1 style="text-align:center; color:orange;">Adopt Our New Friends</h1>
    <div class="pets">
        <div class="pet-card">
            <img src="img/cat.png" alt="Kitty">
            <h2>Name: Kitty<br>Age: 2 years</h2>
            <button><a href="page5addform.php" style="text-decoration:none; color:white;">Adopt</a></button>
        </div>
        <div class="pet-card">
            <img src="img/cat2.jpg" alt="Molly">
            <h2>Name: Molly<br>Age: 1 year</h2>
            <button><a href="page5addform.php" style="text-decoration:none; color:white;">Adopt</a></button>
        </div>
        <div class="pet-card">
            <img src="img/bird2.jpg" alt="Piko">
            <h2>Name: Piko<br>Age: 1 month</h2>
            <button><a href="page5addform.php" style="text-decoration:none; color:white;">Adopt</a></button>
        </div>
        <div class="pet-card">
            <img src="img/dog2.jpg" alt="Boxer">
            <h2>Name: Boxer<br>Age: 2 years</h2>
            <button><a href="page5addform.php" style="text-decoration:none; color:white;">Adopt</a></button>
        </div>
        <div class="pet-card">
            <img src="img/dog3.jpg" alt="Jack">
            <h2>Name: Jack<br>Age: 3 months</h2>
            <button><a href="page5addform.php" style="text-decoration:none; color:white;">Adopt</a></button>
        </div>
    </div>

    <!-- Add More Animals Button -->
    <div class="add-more">
        <button onclick="location.href='addanimals.php'">Add More Animals</button>
    </div>
    <div class="add-more">
        <button onclick="location.href='sitter.php'">Find a sitter </button>
    </div>

    <!-- Footer -->
    <footer>
        <p>&copy; 2023 Pet Shop & Clinic. All rights reserved.</p>
    </footer>
</body>
</html>
