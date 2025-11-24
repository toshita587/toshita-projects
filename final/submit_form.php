<?php
// Database connection
$host = 'localhost';
$dbname = 'final';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Could not connect to the database: " . $e->getMessage());
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $city = $_POST['city'];
    $email = $_POST['email'];
    $service_type = $_POST['service_type'];
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
    $message = $_POST['message'];

    // Insert data into the database
    $sql = "INSERT INTO dog_sitter_request (name, phone, city, email, service_type, start_date, end_date, message) 
            VALUES (:name, :phone, :city, :email, :service_type, :start_date, :end_date, :message)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':name' => $name,
        ':phone' => $phone,
        ':city' => $city,
        ':email' => $email,
        ':service_type' => $service_type,
        ':start_date' => $start_date,
        ':end_date' => $end_date,
        ':message' => $message,
    ]);

    // Fetch the most recent submission (just for confirmation)
    $last_id = $pdo->lastInsertId();
    $stmt = $pdo->prepare("SELECT * FROM dog_sitter_request WHERE id = :id");
    $stmt->execute([':id' => $last_id]);
    $data = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submitted Data</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f3f4f6;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .data-container {
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            width: 400px;
        }
        h1 {
            color: #333;
            text-align: center;
            margin-bottom: 20px;
        }
        p {
            margin: 10px 0;
            font-size: 14px;
        }
        strong {
            color: #333;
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
    <div class="data-container">
        <h1>Submitted Data</h1>
        <?php if (!empty($data)): ?>
            <p><strong>Name:</strong> <?= htmlspecialchars($data['name']) ?></p>
            <p><strong>Phone:</strong> <?= htmlspecialchars($data['phone']) ?></p>
            <p><strong>City or Zip:</strong> <?= htmlspecialchars($data['city']) ?></p>
            <p><strong>Email:</strong> <?= htmlspecialchars($data['email']) ?></p>
            <p><strong>Service Type:</strong> <?= htmlspecialchars($data['service_type']) ?></p>
            <p><strong>Start Date:</strong> <?= htmlspecialchars($data['start_date']) ?></p>
            <p><strong>End Date:</strong> <?= htmlspecialchars($data['end_date']) ?></p>
            <p><strong>Message:</strong> <?= htmlspecialchars($data['message']) ?></p>
            <div class="back-btn">
        <a href="page4.php">&larr; Back to Adoption Page</a>
    </div>
        <?php else: ?>
            <p>No data submitted.</p>
        <?php endif; ?>
    </div>
</body>
</html>
