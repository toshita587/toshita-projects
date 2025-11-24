<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="keywords" content="pet-clinic, pet-care">
    <title>Pet Clinic</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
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
        
        /* Main Section */
        #care {
            font-family: cursive;
            font-size: 50px;
            color: darkblue;
            text-align: center;
            margin-top: 40px;
        }
        #parra {
            font-family: sans-serif;
            color: orange;
            font-size: 50px;
            font-weight: bold;
            text-align: center;
            margin: 20px 0;
        }
        #intro {
            background-color: bisque;
            width: 100%;
            height: 700px;
            text-align: center;
            padding: 20px;
        }
        #intro p {
            font-size: 18px;
            max-width: 800px;
            margin: 0 auto 20px;
            line-height: 1.6;
        }
        #intro button {
            background-color: pink;
            font-family: cursive;
            font-size: 30px;
            text-decoration: none;
            color: red;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        #intro button:hover {
            background-color: #ff69b4;
        }
        #intro img {
            width: 100%;
            height: auto;
            margin-top: 20px;
        }
        
        /* Services Section */
        #services {
            background-color: lightgrey;
            width: 100%;
            padding: 50px 20px;
            text-align: center;
        }
        #services h3 {
            font-family: "Lucida Handwriting", cursive;
            color: crimson;
            font-size: 30px;
            margin-bottom: 20px;
        }
        #services h1 {
            font-family: serif;
            color: black;
            font-size: 60px;
            margin-bottom: 50px;
        }
        .service-box {
            width: 26%;
            float: left;
            margin: 0 2.5%;
            padding: 20px;
            text-align: center;
            background-color: white;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            border-radius: 10px;
        }
        .service-box img {
            width: 100%;
            height: auto;
            border-radius: 10px;
        }
        .service-box h1 {
            font-family: cursive;
            color: crimson;
            margin: 20px 0;
        }
        .service-box p {
            color: #333;
            font-size: 18px;
        }
        .know-more {
            background-color: black;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            font-family: cursive;
            font-size: 20px;
            border-radius: 5px;
            transition: background-color 0.3s;
        }
        .know-more:hover {
            background-color: pink;
            color: black;
        }
        #services::after {
            content: "";
            display: block;
            clear: both;
        }

        /* Experts Section */
        #experts {
            width: 100%;
            padding: 50px 20px;
            text-align: center;
            background-color: #f9f9f9;
        }
        #experts h1 {
            color: orange;
            font-family: cursive;
            font-size: 100px;
            margin-bottom: 20px;
        }
        #experts h4 {
            color: grey;
            font-family: Georgia, serif;
            font-size: 50px;
            margin-bottom: 40px;
        }
        .expert-box {
            display: inline-block;
            width: 30%;
            padding: 20px;
            text-align: center;
            margin: 0 10px;
            background-color: white;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            border-radius: 10px;
        }
        .expert-box img {
            width: 100%;
            height: auto;
            border-radius: 10px;
        }
        .expert-box h3 {
            color: crimson;
            font-size: 24px;
            margin: 20px 0;
        }
        .expert-box p {
            font-size: 18px;
            color: #666;
        }

        /* Footer */
        footer {
            background-color: #333;
            color: white;
            padding: 20px 0;
            text-align: center;
        }
        footer p {
            font-size: 16px;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .service-box, .expert-box {
                width: 80%;
                margin: 20px auto;
            }
            #care {
                font-size: 40px;
            }
            #parra {
                font-size: 40px;
            }
            #services h1 {
                font-size: 40px;
            }
            #experts h1 {
                font-size: 70px;
            }
        }
    </style>
</head>
<body>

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
    </ul>
</nav>

<!-- Intro Section -->
<div id="intro">
    <h1 id="care">Pet's Care Clinic</h1>
    <p id="parra">Quality care of your pets because<br>they deserve a lot</p>
    
    <img src="img/slide1-element.png" alt="Pet Care">
</div>

<!-- Services Section -->
<div id="services">
    <h3>What We Do</h3>
    <h1>Main Services of Clinic</h1>

    <div class="service-box">
        <img src="img/25.jpg" alt="Emergency Care">
        <h1>Emergency and Critical Care</h1>
        <p>If you have an emergency during our normal business hours, please give us a call!</p>
    </div>
    <div class="service-box">
        <img src="img/12.jpg" alt="Pet Wellness" >
        <h1>Pet Wellness Services</h1>
        <p>We offer a variety of customized pet wellness plans designed to maintain your pet’s good health!</p>
    </div>
    <div class="service-box">
        <img src="img/img3.webp" alt="Surgical Care">
        <h1>Surgical Care Services</h1>
        <p>From spaying to soft tissue surgery, we offer a wide range of surgical procedures!</p>
    </div>

    <button><a href="service.php" class="know-more">Know More</a></button>
      
</div>

<!-- Experts Section -->
<div id="experts">
    <h1>Meet Our Experts</h1>
    <h4>Highly qualified with more than 10 years of experience</h4>

    <div class="expert-box">
        <img src="img/doc1.jpg" alt="Dr. Mary Gill">
        <h3>Dr. Mary Gill</h3>
        <p>Doctor of Veterinary Medicine<br>ECFVG at Oklahoma State University</p>
    </div>
    <div class="expert-box">
        <img src="img/doc2.jpg" alt="Dr. John Doe">
        <h3>Dr. John Doe</h3>
        <p>Doctor of Veterinary Medicine<br>ECFVG at Oklahoma State University</p>
    </div>
    <div class="expert-box">
        <img src="img/doc3.jpg" alt="Dr. Jane Smith">
        <h3>Dr. Jane Smith</h3>
        <p>Doctor of Veterinary Medicine<br>ECFVG at Oklahoma State University</p>
    </div>
</div>

<!-- Footer -->
<footer>
    <p>&copy; 2024 Pet's Care Clinic. All Rights Reserved.</p>
</footer>

</body>
</html>
