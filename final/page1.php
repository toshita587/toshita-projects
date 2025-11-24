<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Form</title>
    <style>
        body {
            font-family: cursive;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-color: #f0f0f0;
            background-image: url('img/finally.png');
            background-size: cover;
        }

        .overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1000;
        }

        .form-container {
            display: none;
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background-color: #556B2F;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.2);
            z-index: 1001;
            width: 300px;
            color: #fff;
        }

        .form-container h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        .form-container label {
            display: block;
            margin-bottom: 5px;
        }

        .form-container input {
            width: 90%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 3px;
        }

        .form-container button {
            width: 100%;
            padding: 10px;
            background-color: #4CAF50;
            color: #fff;
            border: none;
            border-radius: 3px;
            cursor: pointer;
        }

        .form-container button:hover {
            background-color: #45a049;
        }

        .form-container .close-btn {
            position: absolute;
            top: 10px;
            right: 10px;
            color: #fff;
            font-size: 20px;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <!-- Overlay -->
    <div class="overlay" id="overlay"></div>

    <!-- Popup Form -->
    <div class="form-container" id="popupForm">
        <span class="close-btn" onclick="closePopup()">×</span>
        <h2>Register</h2>
        <form method="post">
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>

            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>

            <button type="submit" name="submit">Register</button>
        </form>
    </div>

    <script>
        //popup form 
        window.onload = function () {
            setTimeout(function () {
                document.getElementById('overlay').style.display = 'block';
                document.getElementById('popupForm').style.display = 'block';
            }, 1000);
        };

        // Close popup
        function closePopup() {
            document.getElementById('overlay').style.display = 'none';
            document.getElementById('popupForm').style.display = 'none';
        }
    </script>

    <?php
    if (isset($_POST['submit'])) {
        $servername = 'localhost';
        $username = 'root';
        $password = '';
        $dbname = 'final';

        // Connect to the database
        $conn = mysqli_connect($servername, $username, $password, $dbname);

        if (!$conn) {
            echo "<script>alert('Database connection failed.');</script>";
        } else {
            $email = $_POST['email'];
            $password = $_POST['password'];

            if (!empty($email) && !empty($password)) {
                $sql = "INSERT INTO reg1 (email, password) VALUES ('$email', '$password')";
                if (mysqli_query($conn, $sql)) {
                    echo "<script>
                            alert('Registration successful.');
                            window.location.href='page2.php';
                          </script>";
                } else {
                    echo "<script>alert('Error: " . mysqli_error($conn) . "');</script>";
                }
            } else {
                echo "<script>alert('Please fill all fields.');</script>";
            }
        }
    }
    ?>
</body>
</html>
