<?php
// Database Connection
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'php';

$conn = new mysqli($host, $user, $pass, $dbname);

// Check Connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle Editing a User
if (isset($_POST['edit_user'])) {
    $id = $_POST['id'];
    $username = $_POST['username'];

    if (!empty($username)) {
        $sql = "UPDATE admins SET username = '$username' WHERE id = $id";
        if ($conn->query($sql)) {
            echo "<script>alert('User updated successfully');</script>";
        } else {
            echo "<script>alert('Error updating user: " . $conn->error . "');</script>";
        }
    } else {
        echo "<script>alert('Username cannot be empty');</script>";
    }
}

// Handle Deleting a User
if (isset($_GET['delete_id']) && is_numeric($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    $sql = "DELETE FROM admins WHERE id = $delete_id";
    if ($conn->query($sql)) {
        echo "<script>alert('User deleted successfully');</script>";
    } else {
        echo "<script>alert('Error deleting user');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin List</title>
    <style>
        /* Global styles */
        body {
            font-family: 'Arial', sans-serif;
            background-color:pink;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .container {
            background-color:wheat;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);
            border-radius: 8px;
            padding: 30px;
            max-width: 600px;
            width: 90%;
        }

        h1, h2 {
            text-align: center;
            font-size: 24px;
            color: #333333;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table, th, td {
            border: 1px solid black;
            text-align: left;
        }

        th, td {
            padding: 10px;
        }

        button {
            padding: 12px;
            font-size: 16px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        button:hover {
            background-color: #0056b3;
        }

        .link {
            text-align: center;
            margin-top: 15px;
        }

        .link a {
            color: #007bff;
            text-decoration: none;
            font-size: 14px;
            transition: color 0.3s;
        }

        .link a:hover {
            color: #0056b3;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Admin List</h2>
    <!-- Display Users -->
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>delete</th>
                <th>edit</th> 
            </tr>
        </thead>
        <tbody>
            <?php
            // Fetch and display records from the `admins` table
            $sql = "SELECT * FROM admins";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                // Display each row
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>
                            <td>{$row['id']}</td>
                            <td>{$row['username']}</td>
                            <td>
                                <a href='?delete_id={$row['id']}' onclick='return confirm(\"Are you sure?\")'>Delete</a>
                            </td>
                            <td>
                                <a href='?edit_id={$row['id']}'>Edit</a>
                            </td>
                        </tr>";
                }
            } else {
                echo "<tr><td colspan='4'>No admins found.</td></tr>";
            }
            ?>
        </tbody>
    </table>

    <?php
    // Edit form if 'edit_id' is set in the URL
    if (isset($_GET['edit_id'])) {
        $edit_id = $_GET['edit_id'];
        $sql = "SELECT * FROM admins WHERE id = $edit_id";
        $result = $conn->query($sql);
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            echo "
            <h3>Edit User</h3>
            <form method='POST'>
                <input type='hidden' name='id' value='{$row['id']}'>
                <input type='text' name='username' value='{$row['username']}' required>
                <button type='submit' name='edit_user'>Update User</button>
            </form>";
        }
    }
    ?>

    <div class="link">
        <a href="adminfirst.php">Go to Admin registration</a>
    </div>
</div>

</body>
</html>
