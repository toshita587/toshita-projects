<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="keywords" content="pet-clinic, pet-care">
    <title>Home</title>
    <style>
        
        body {
            background-color: #fff;
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }

         
        nav ul {
            list-style-type: none;
            text-align: center;
            margin: 0;
            padding: 0px;
            background-color:#8B5E3C;
            margin-top: 0;
            height: 40px;
        }

        nav li {
            display: inline;
            margin: 0 20px;
            margin-top: 0;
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


        nav a:visited {
            color: white;
        }

        nav a:active {
            color: red;
            background-color: white;
        }

        
        header {
            background-color: lemonchiffon; /* Royal Purple */
            color: black;
            font-family: 'Cursive';
            padding: 30px;
            text-align: center;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        header h1 {
            font-size: 50px;
            font-family: 'Great Vibes', cursive;
            margin: 0;
        }

        /* Hero Section */
        #hero {
            background-image: url('img/petback2.jpg');
            background-size: cover;
            height: 500px;
            text-align: center;
            color: brown;
            padding: 40px 20px;
            position: relative;
        }

        #hero h1 {
            font-size: 80px;
            font-family: 'Great Vibes', cursive;
            color: pink;
        }

        #hero p {
            font-size: 24px;
            color: crimson;
            font-weight: bold;
            font-family: 'Lobster', cursive;
        }

        /* About Section */
        #about {
            padding: 40px;
            background-color: #f9f9f9;
            text-align: center;
        }

        #about h1 {
            font-family: "Lucida Handwriting", cursive;
            font-size: 40px;
            color: #333;
        }

        .about-images {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 20px;
            margin-top: 30px;
        }

        .about-images img {
            width: 200px;
            height: 200px;
            border-radius: 30%;
            transition: transform 0.3s;
        }

        .about-images img:hover {
            transform: scale(1.1);
        }

        /* Special Offers Section */
        .special-offers {
            background-color: mediumpurple;
            text-align: center;
            padding: 30px;
            color: white;
        }

        .special-offers marquee {
            font-size: 30px;
            font-weight: bold;
        }

        .special-offers a {
            font-size: 20px;
            color: white;
            text-decoration: none;
            font-weight: bold;
            padding: 10px 20px;
            background-color: black;
            border-radius: 5px;
            transition: background-color 0.3s;
        }

        .special-offers a:hover {
            background-color: pink;
        }

        /* Our Work Section */
        .our-work {
            display: flex;
            justify-content: space-around;
            align-items: center;
            padding: 40px;
            background-color: #fff;
        }

        .our-work img {
            width: 300px;
            border-radius: 10%;
        }

        .our-work div {
            flex: 1;
            padding-left: 20px;
            text-align: left;
        }

        .our-work h1 {
            font-size: 50px;
            font-family: cursive;
            color: #f5a623;
        }

        .our-work h3 {
            font-size: 30px;
            color: #333;
            font-family: cursive;
        }

        .our-work p {
            font-size: 18px;
            color: #333;
        }

        .our-work button {
            background-color: #f5a623;
            color: white;
            font-size: 20px;
            padding: 10px 20px;
            border: none;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .our-work button:hover {
            background-color: #333;
        }

        /* Contact Section */
        .contact {
            background-color: purple;
            color: white;
            text-align: center;
            padding: 40px;
        }

        .contact h1 {
            font-size: 40px;
            color: white;
        }

        .contact table {
            width: 60%;
            margin: 0 auto;
            font-size: 18px;
            color: white;
        }

        .contact table td {
            padding: 10px;
        }

        .contact table a {
            color: white;
            text-decoration: none;
            font-weight: bold;
        }

        /* Footer Section */
        footer {
            background-color: black;
            color: white;
            padding: 20px;
            text-align: center;
        }
    </style>
</head>
<body>



<!-- Header -->
<header>
    <h1>Welcome to Pets Care</h1>
</header>

<!-- Navigation -->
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
        <li><a href="cart.php" target="_blank"> cart</a></li>
    </ul>
   
</nav>

<!-- Hero Section -->
<div id="hero">
    <h1>Keep Your Pet Happy</h1>
    <p>“Love of animals is a universal impulse, a common ground on which all of us may meet. By loving and understanding animals, perhaps we humans shall come to understand each other.”</p>
</div>

<!-- About Section -->
<div id="about">
    <h1>About Us</h1>
    <div class="about-images">
        <img src="img/doc.jpg" alt="Doctor">
        <img src="img/doc2.webp" alt="Doctor 2">
        <img src="img/bird.jpg" alt="Bird">
        <img src="img/cat.jpg" alt="Cat">
    </div>
    <div class="about-images">
        <p>1000+ Served</p>
        <img src="img/rep.jpg" alt="Reputation">
        <p>50+ Years of Experience</p>
    </div>
</div>

<!-- Special Offers Section -->
<div class="special-offers">
    <marquee>Get 20% off on your first booking</marquee>
    <a href="page3.php" target="_blank">BOOK NOW</a>
</div>

<!-- Our Work Section -->
<div class="our-work">
    <div>
        <h3>We Love Our Job!</h3>
        <h1>We'll Make Your Pets Really Happy</h1>
        <p>Hundreds of pet owners trust us to take care of their beloved family members. You won’t be disappointed.</p>
        <button><a href="page2.php" style="text-decoration:none; color:white;">Learn More</a></button>
    </div>
    <div>
        <img src="img/22.jpg" alt="Pet Care">
        <img src="img/23.jpg" alt="Pet Care">
    </div>
</div>

<!-- Contact Section -->
<div class="contact">
    <h1>Contact Information</h1>
    <table>
        <tr>
            <td>Contact:</td>
            <td>234575648</td>
        </tr>
        <tr>
            <td>Email:</td>
            <td><a href="mailto:hello@gmail.com">hello@gmail.com</a></td>
        </tr>
        <tr>
            <td>Location:</td>
            <td>4th floor, Spaze Business Park, Badshahpur, Sector 66, Gurugram, Haryana 122102</td>
        </tr>
    </table>
    <h2>About Us:</h2>
    <h3>Pet Clinic:</h3>
    <ul>
        <li>Veterinary Services</li>
        <li>Emergency Care</li>
        <li>Wellness Programs</li>
        <li>Pet Insurance</li>
    </ul>
    <h3>Pet Shop:</h3>
    <ul>
        <li>Pet Supplies</li>
        <li>Food & Treats</li>
        <li>Grooming Products</li>
        <li>Toys & Accessories</li>
    </ul>
</div>

<!-- Footer Section -->
<footer>
    <p>&copy; 2024 Pets Care. All Rights Reserved.</p>
</footer>

</body>
</html>