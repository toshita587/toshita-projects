<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="keywords" content="add animal, pet adoption, pet care">
    <title>Add Animal for Adoption</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #fdf6e3;
            padding: 20px;
        }

        h1 {
            text-align: center;
            color: #f5a623;
            font-family: 'Cursive';
        }

        .form-container {
            width: 50%;
            margin: 20px auto;
            padding: 20px;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
        }

        label {
            font-weight: bold;
            color: #333;
            display: block;
            margin-bottom: 8px;
        }

        input, textarea, select, button {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        button {
            background-color: #f5a623;
            color: white;
            font-size: 16px;
            font-weight: bold;
            border: none;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        button:hover {
            background-color: #333;
            color: white;
        }

        .back-btn {
            text-align: center;
            margin-top: 20px;
        }

        .back-btn a {
            color: #f5a623;
            font-size: 16px;
            font-weight: bold;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <h1>Add Animal for Adoption</h1>
    <div class="form-container">
    <form method="POST" enctype="multipart/form-data">

            <label for="name">Animal Name</label>
            <input type="text" id="name" name="name" placeholder="Enter animal's name" required>

            <label for="age">Age</label>
            <input type="text" id="age" name="age" placeholder="Enter animal's age (e.g., 2 years)" required>

            <label for="type">Type</label>
            <select id="type" name="type" required>
                <option value="Dog">Dog</option>
                <option value="Cat">Cat</option>
                <option value="Bird">Bird</option>
                <option value="Other">Other</option>
            </select>

            <label for="description">Description</label>
            <textarea id="description" name="description" rows="4" placeholder="Enter animal's description (e.g., personality, breed, etc.)"></textarea>

            <label for="image">Upload Image</label>
            <input type="file" id="image" name="image" accept="image/*" required>

            <button type="submit" name="submit">Add Animal</button>
        </form>
    </div>
    <div class="back-btn">
        <a href="page4.php">&larr; Back to Adoption Page</a>
    </div>
</body>
<?php
if (isset($_POST['submit'])) {
    if (!isset($_FILES['image'])) {
        echo "<script>alert('File input missing or not uploaded correctly.');</script>";
        exit;
    }

    // Database connection
    $con = mysqli_connect('localhost', 'root', '', 'final');
    if (!$con) {
        die("Database connection failed: " . mysqli_connect_error());
    }

    // Collect form data
    $name = mysqli_real_escape_string($con, $_POST['name']);
    $age = mysqli_real_escape_string($con, $_POST['age']);
    $type = mysqli_real_escape_string($con, $_POST['type']);
    $description = mysqli_real_escape_string($con, $_POST['description']);

    // File upload handling
    if ($_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $target_dir = "uploads/"; // Directory to save uploaded files
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true); // Create uploads directory if it doesn't exist
        }

        $image_name = uniqid() . "_" . basename($_FILES['image']['name']); // Unique file name
        $target_file = $target_dir . $image_name; // Full path

        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif']; // Allowed file extensions
        $file_extension = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        if (in_array($file_extension, $allowed_extensions)) {
            if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
                // Save the relative path to the database
                $image_path = mysqli_real_escape_string($con, $target_file);
                $sql = "INSERT INTO animals (name, age, type, description, image) VALUES ('$name', '$age', '$type', '$description', '$image_path')";
                if (mysqli_query($con, $sql)) {
                    echo "<script>alert('Animal added successfully!'); window.location.href = 'page4.php';</script>";
                } else {
                    echo "<script>alert('Database error: Unable to add animal.');</script>";
                }
            } else {
                echo "<script>alert('Error: Unable to move uploaded file.');</script>";
            }
        } else {
            echo "<script>alert('Invalid file type. Allowed types: JPG, JPEG, PNG, GIF.');</script>";
        }
    } else {
        $error_message = match ($_FILES['image']['error']) {
            UPLOAD_ERR_INI_SIZE => 'File is too large. Check upload_max_filesize in php.ini.',
            UPLOAD_ERR_FORM_SIZE => 'File exceeds the MAX_FILE_SIZE directive in the form.',
            UPLOAD_ERR_PARTIAL => 'File was only partially uploaded.',
            UPLOAD_ERR_NO_FILE => 'No file was uploaded.',
            UPLOAD_ERR_NO_TMP_DIR => 'Missing temporary folder on server.',
            UPLOAD_ERR_CANT_WRITE => 'Failed to write file to disk.',
            UPLOAD_ERR_EXTENSION => 'A PHP extension stopped the file upload.',
            default => 'Unknown file upload error.',
        };
        echo "<script>alert('Error: $error_message');</script>";
    }

    mysqli_close($con);
}
?>





</html>
