<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Pet Shop & Clinic</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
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

        /* Body Styles */
        body {
            font-family: Arial, sans-serif;
            background-color: lemonchiffon;
            padding: 0;
            margin: 0;
        }

        /* Header */
        header {
            background-color: orange;
            color: white;
            text-align: center;
            padding: 20px;
            margin-bottom: 20px;
        }
        header h1 {
            font-size: 36px;
        }

        /* Container for Contact Information and Form */
        .container {
            width: 80%;
            max-width: 800px;
            margin: 0 auto;
            background-color: beige;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }

        /* Sections within the container */
        section {
            margin-bottom: 30px;
        }
        section h2 {
            color: orange;
            font-size: 28px;
            margin-bottom: 10px;
        }
        section p {
            color: #333;
            font-size: 18px;
            line-height: 1.6;
        }

        /* Contact Form Styles */
        label {
            font-size: 18px;
            margin-bottom: 5px;
            display: block;
        }
        input[type="text"],
        input[type="email"],
        textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            font-size: 16px;
            border: 1px solid #ccc;
            border-radius: 5px;
            resize: none;
        }
        textarea {
            height: 150px;
        }
        .button {
            background-color: black;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 5px;
            font-size: 18px;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        .button:hover {
            background-color: pink;
        }

        /* Footer Styles */
        footer {
            background-color: darkorange;
            color: white;
            text-align: center;
            padding: 20px;
            position: relative;
            bottom: 0;
            width: 100%;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .container {
                width: 90%;
            }
            nav li {
                display: block;
                margin: 10px 0;
            }
            header h1 {
                font-size: 28px;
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

<!-- Header -->
<header>
    <h1>Contact Us</h1>
</header>

<!-- Contact Form Container -->
<div class="container">

    <!-- Contact Information Section -->
    <section>
        <h2>Contact Information</h2>
        <p>Feel free to get in touch with us for any inquiries or appointments.</p>
        <address>
            <p><strong>Pet Shop & Clinic</strong></p>
            <p>132 Main Street</p>
            <p>Ahemdabad, Gujrat</p>
            <p>Phone: (3773674727921)</p>
            <p>Email: <a href="mailto:petcare@gmail.com">petcare@gmail.com</a></p>
        </address>
    </section>

    <!-- Contact Form Section -->
    <section>
        <h2>Contact Form</h2>
        <form method="POST">
            <label for="name">Name:</label>
            <input type="text" id="name" name="name" required><br>

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required><br>

            <label for="message">Message:</label>
            <textarea id="message" name="message" required></textarea><br>

            <input class="button" type="submit" name="submit" value="Submit">
        </form>
    </section>

</div>

<!-- Footer -->
<footer>
    <p>&copy; 2023 Pet Shop & Clinic. All Rights Reserved.</p>
</footer>

<!-- PHP Script for Form Submission -->
<?php
if(isset($_POST['submit'])) {
    $con = mysqli_connect('localhost', 'root', '', 'final');
    if($con) {
        $name = $_POST['name'];
        $email = $_POST['email'];
        $message = $_POST['message'];
        $insert_query = "INSERT INTO contact (Name, Email, Message) VALUES ('$name', '$email', '$message')";
        $result = mysqli_query($con, $insert_query);
        if($result) {
            echo "<script> alert('Your message has been sent. We will contact you soon.')</script>";
        } else {
            echo "<script> alert('Message could not be sent. Please try again later.')</script>";
        }
    } else {
        echo "<script> alert('Database connection failed.')</script>";
    }
}
?>

</body>
</html>
