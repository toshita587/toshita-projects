<!DOCTYPE html>
<html>
<head>
    <title>View Appointments</title>
    <style>
        table {
            width: 80%;
            border-collapse: collapse;
            margin: 20px auto;
        }
        table, th, td {
            border: 1px solid black;
            text-align: center;
        }
        th, td {
            padding: 10px;
            background-color: lemonchiffon;
        }
        th {
            background-color: lemonchiffon;
        }
    </style>
</head>
<body style="background-image:url('img/appointmentss.jpg')">
    <center>
        <h1>Appointment Records</h1>
        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Contact</th>
                <th>Appointment Time</th>
            </tr>

            <?php
            // Database connection details
            $host = 'localhost';
            $user = 'root';
            $password = '';
            $dbname = 'final';

            // Connect to the database
            $con = mysqli_connect($host, $user, $password, $dbname);

            // Check if the connection is successful
            if ($con) {
                // Query to fetch data from the appointment table
                $query = "SELECT * FROM appointment";
                $result = mysqli_query($con, $query);

                // Check if the table has data
                if (mysqli_num_rows($result) > 0) {
                    // Loop through each row and display data
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>
                                <td>{$row['id']}</td>
                                <td>{$row['name']}</td>
                                <td>{$row['email']}</td>
                                <td>{$row['contact']}</td>
                                <td>{$row['appointment_time']}</td>
                              </tr>";
                    }
                } else {
                    echo "<tr><td colspan='5'>No Records Found</td></tr>";
                }
            } else {
                echo "<script>alert('Connection failed. Please check your database settings.')</script>";
            }

            // Close the database connection
            mysqli_close($con);
            ?>
        </table>
    </center>
</body>
</html>
