<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adoption Form</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color:wheat;
            background-size: cover;
            background-position: center;
            margin: 0;
            padding: 0;
        }

        form {
            display: flex;
            justify-content: center;
            align-items: center;
            
        }

        fieldset {
            background-color: #FFF8DC;
            border: 6px solid #f4a261;
            border-radius: 10px;
            padding: 30px;
            width: 400px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            height:100vh;
        }

        legend {
            font-size: 36px;
            color: #2c3e50;
            margin-bottom: 15px;
        }

        label {
            font-size: 16px;
            color: #333;
            margin-bottom: 8px;
            display: block;
        }

        input[type="text"], input[type="email"], input[type="datetime-local"], textarea {
            width: 100%;
            padding: 10px;
            margin: 8px 0 15px 0;
            border-radius: 5px;
            border: 1px solid #ccc;
            font-size: 16px;
        }

        input[type="checkbox"] {
            margin-right: 10px;
        }

        input[type="submit"] {
            background-color: #f4a261;
            color: white;
            border: none;
            border-radius: 5px;
            padding: 12px;
            font-size: 18px;
            cursor: pointer;
            width: 100%;
        }

        input[type="submit"]:hover {
            background-color: #e76f51;
        }

        input::placeholder {
            color: #aaa;
        }

        .center {
            text-align: center;
        }
    </style>
</head>
<body>
    <form method="post" enctype="multipart/form-data">
        <fieldset>
            <h1>Adoption Form</h1>
            <label for="name">Name:</label>
            <input type="text" id="name" name="Name" placeholder="Enter your name" required><br>

            <label for="email">E-Mail:</label>
            <input type="email" id="email" name="Email" placeholder="Enter your email" required><br>

            <label for="address">Address:</label>
            <textarea id="address" name="Address" placeholder="Enter your address" rows="4" required></textarea><br>

            <label for="contact">Contact:</label>
            <input type="text" id="contact" name="Contact" placeholder="Enter contact number" pattern="\d{10}" required><br>

            <label>Preferred Pet:</label><br>
            <input type="checkbox" value="Dog" name="pet[]"> Dog
            <input type="checkbox" value="Cat" name="pet[]"> Cat
            <input type="checkbox" value="Bird" name="pet[]"> Bird
            <input type="checkbox" value="Small Mammal" name="pet[]"> Small Mammal
            <input type="checkbox" value="Reptile" name="pet[]"> Reptile<br><br>

            <label for="Timep">Pick-Up Time:</label>
            <input type="datetime-local" id="Timep" name="Timep" required><br>

            <input type="submit" value="Submit" name="submit">
        </fieldset>
    </form>

    <?php
    if (isset($_POST['submit'])) {
        // Connect to the database
        $con = mysqli_connect('localhost', 'root', '', 'final');
        if (!$con) {
            die("Connection failed: " . mysqli_connect_error());
        }

        // Collect form data
        $name = $_POST['Name'];
        $email = $_POST['Email'];
        $address = $_POST['Address'];
        $contact = $_POST['Contact'];

        // Handle the pet checkboxes
        $pet = isset($_POST['pet']) ? implode(", ", $_POST['pet']) : '';

        $timep = $_POST['Timep'];

        // Insert data into the database
        $i = "INSERT INTO adoption(Name, Email, Address, contact, pet, time)
              VALUES ('$name', '$email', '$address', '$contact', '$pet', '$timep')";

        $res = mysqli_query($con, $i);

        // Check for successful insertion
        if ($res) {
            echo "<script>
                    alert('Adoption confirmed');
                    window.location.href='page4.php';
                  </script>";
        } else {
            echo "<script>alert('Data not inserted');</script>";
        }

        // Close the database connection
        mysqli_close($con);
    }
    ?>
</body>
</html>
