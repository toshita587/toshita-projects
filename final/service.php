<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="keywords" content="pet-clinic, pet-care">
    <title>Our Services</title>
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
            margin: 0;
            padding: 10px 0;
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

        /* Body and Header */
        body {
            font-family: Arial, sans-serif;
            background-color: #fdf5e6;
            margin: 0;
            padding: 0;
        }

        header {
            text-align: center;
            background-color: orange;
            color: white;
            padding: 20px;
        }
        header h1 {
            font-size: 60px;
            font-family: cursive;
            color: crimson;
        }

        /* Service Section */
        .service-section {
            width: 100%;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-around;
            padding: 20px;
            margin-top: 20px;
        }
        .service-item {
            background-color: blanchedalmond;
            width: 48%;
            margin-bottom: 20px;
            text-align: center;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }
        .service-item:hover {
            transform: scale(1.05);
        }
        .service-item img {
            width: 200px;
            height: 200px;
            object-fit: cover;
            border-radius: 5px;
        }
        .service-item h1 {
            font-family: fantasy;
            color: black;
            margin-top: 10px;
            font-size: 22px;
        }
        .service-item a {
            text-decoration: none;
            color: black;
        }

        /* Gallery Section */
        .gallery {
            width: 100%;
            text-align: center;
            margin-top: 40px;
        }
        .gallery h1 {
            font-family: cursive;
            font-size: 60px;
            color: darkorange;
            margin-bottom: 40px;
        }
        .gallery-images {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
        }
        .gallery-images img {
            width: 300px;
            height: 200px;
            object-fit: cover;
            margin: 10px;
            border-radius: 10px;
            transition: transform 0.3s;
        }
        .gallery-images img:hover {
            transform: scale(1.05);
        }

        /* Footer */
        footer {
            background-color: darkorange;
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 40px;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .service-item {
                width: 100%;
            }
            .gallery-images img {
                width: 90%;
                margin-bottom: 20px;
            }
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

<!-- Header Section -->
<header>
    <h1>Our Services</h1>
</header>

<!-- Service Section -->
<div class="service-section">

    <div class="service-item">
        <a href="page4.php" target="_blank">
            <img src="img/18.png" alt="Trusted Adoption Place">
            <h1>Trusted Adoption Place</h1>
        </a>
    </div>

    <div class="service-item">
        <a href="petclinic.php" target="_blank">
            <img src="img/14.png" alt="Best Medical Services">
            <h1>Best Medical Services</h1>
        </a>
    </div>

    <div class="service-item">
        <a href="petclinic.php" target="_blank">
            <img src="img/15.png" alt="24/7 Opening Clinics">
            <h1>24/7 Opening Clinics</h1>
        </a>
    </div>

    <div class="service-item">
        <a href="products.php" target="_blank">
            <img src="img/19.png" alt="Best Pet Product Stores">
            <h1>Best Pet Product Stores</h1>
        </a>
    </div>

    <div class="service-item">
        <a href="petclinic.php" target="_blank">
            <img src="img/20.png" alt="Highly Qualified Doctors">
            <h1>Highly Qualified Doctors and Friendly Staff</h1>
        </a>
    </div>

</div>

<!-- Gallery Section -->
<div class="gallery">
    <h1>Our Gallery</h1>
    <div class="gallery-images">
        <img src="img/pic1.jpg" alt="Gallery Image 1">
        <img src="img/pic2.jpg" alt="Gallery Image 2">
        <img src="img/pic3.jpg" alt="Gallery Image 3">
        <img src="img/pic4.jpg" alt="Gallery Image 4">
        <img src="img/pic5.jpg" alt="Gallery Image 5">
        <img src="img/pic6.jpg" alt="Gallery Image 6">
        <img src="img/pic7.jpg" alt="Gallery Image 7">
        <img src="img/pic8.jpg" alt="Gallery Image 8">
    </div>
</div>

<!-- Footer -->
<footer>
    <p>&copy; 2023 Pet Shop & Clinic. All Rights Reserved.</p>
</footer>

</body>
</html>
