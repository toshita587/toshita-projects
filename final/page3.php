<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointment Form</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-image: url('img/app.avif');
            background-size: cover;
            background-position: center;
            margin: 0;
            padding: 0;
        }

        form {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        fieldset {
            background-color: #FFF8DC;
            border: 6px solid #f4a261;
            border-radius: 10px;
            padding: 30px;
            width: 300px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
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

        input[type="text"], input[type="email"], input[type="datetime-local"] {
            width: 100%;
            padding: 10px;
            margin: 8px 0 15px 0;
            border-radius: 5px;
            border: 1px solid #ccc;
            font-size: 16px;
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
    <form method="POST">
        <fieldset>
            <h1>details</h1>
            <label for="name">Name:</label>
            <input type="text" id="name" name="name" placeholder="Enter your name" required>

            <label for="email">E-Mail:</label>
            <input type="email" id="email" name="email" placeholder="Enter your email" required>

            <label for="contact">Contact:</label>
            <input type="text" id="contact" name="contact" placeholder="Enter contact number" pattern="\d{10}" required>

            <label for="appointment_time">Appointment Time:</label>
            <input type="datetime-local" id="appointment_time" name="appointment_time" required>

            <input type="submit" value="Submit" name="Submit">
        </fieldset>
    </form>

    <?php 
    if(isset($_POST['Submit'])) {
        $con = mysqli_connect('localhost', 'root', '', 'final');
        if($con) {
            $name = $_POST['name'];
            $email = $_POST['email'];
            $contact = $_POST['contact'];
            $appointment_time = $_POST['appointment_time'];

            $q = "INSERT INTO appointment(name, email, contact, appointment_time) 
                  VALUES ('$name', '$email', '$contact', '$appointment_time')";
            $result = mysqli_query($con, $q);
            if ($result == 1) {
                echo "<script>
                        alert('Appointment successful.');
                        window.location.href='page2.php';
                      </script>";
            } else {
                echo "<script>alert('Data not Inserted');</script>";
            }
        } else {
            echo "<script>alert('Connection Failed');</script>";
        }
    }
    ?>
</body>
</html>
