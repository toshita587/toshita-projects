<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pet Shop Reviews</title>
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
            background-color: #f9f9f9;
            margin: 0;
            padding: 0;
        }
        header {
            background-color: crimson;
            color: white;
            text-align: center;
            padding: 20px;
        }
        .bar {
            background-color: black;
            padding: 10px;
        }
        nav ul {
            list-style-type: none;
            text-align: center;
            margin: 0;
            padding: 0;
        }
        nav li {
            display: inline;
            padding: 20px;
        }
        nav a {
            color: white;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
        }
        nav a:hover {
            background-color: pink;
            color: black;
        }
        .review {
            background-color: #fff;
            margin: 20px auto;
            padding: 20px;
            border-radius: 8px;
            width: 80%;
            max-width: 1000px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .review h2 {
            font-size: 24px;
            color: #333;
            margin-bottom: 10px;
        }
        .user-info {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
        }
        .user-info img {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            margin-right: 15px;
        }
        .review-text {
            color: #555;
            font-size: 16px;
            line-height: 1.6;
        }
        .form-container {
            width: 80%;
            margin: 20px auto;
            padding: 20px;
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .form-container h2 {
            margin-bottom: 20px;
            font-size: 20px;
        }
        .form-container input, .form-container textarea, .form-container button {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .form-container button {
            background-color: crimson;
            color: white;
            font-weight: bold;
            cursor: pointer;
        }
        .form-container button:hover {
            background-color: black;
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
    <h1>Pet Shop Reviews</h1>
</header>

<!-- Add Review Form -->
<div class="form-container">
    <h2>Add Your Review</h2>
    <form method="POST">
        <input type="text" name="username" placeholder="Enter your name" required>
        <textarea name="review" rows="4" placeholder="Write your review" required></textarea>
        <button type="submit" name="submit">Submit Review</button>
    </form>
</div>

<!-- Review Section -->
<div id="reviews">
    <h2 style="text-align: center; margin-top: 20px;">Customer Reviews</h2>
    <?php
    // Connect to the database
    $con = mysqli_connect('localhost', 'root', '', 'final');

    if (!$con) {
        die("Database connection failed: " . mysqli_connect_error());
    }

    // Handle form submission
    if (isset($_POST['submit'])) {
        $username = mysqli_real_escape_string($con, $_POST['username']);
        $review = mysqli_real_escape_string($con, $_POST['review']);

        // Insert review into database
        $sql = "INSERT INTO reviews (username, review_text) VALUES ('$username', '$review')";
        if (mysqli_query($con, $sql)) {
            echo "<script>alert('Thank you for your review!'); window.location.reload();</script>";
        } else {
            echo "Error: " . mysqli_error($con);
        }
    }

    // Fetch and display reviews
    $query = "SELECT * FROM reviews ORDER BY id DESC";
    $result = mysqli_query($con, $query);

    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<section class='review'>
                    <div class='user-info'>
                        
                        <h2>" . htmlspecialchars($row['username']) . "</h2>
                    </div>
                    <p class='review-text'>" . htmlspecialchars($row['review_text']) . "</p>
                  </section>";
        }
    } else {
        echo "<p style='text-align: center;'>No reviews yet. Be the first to add one!</p>";
    }

    mysqli_close($con);
    ?>
</div>

</body>
</html>
