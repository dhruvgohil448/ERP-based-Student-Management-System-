<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Student Fees</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        .container {
            width: 50%;
            margin: 0 auto;
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        label {
            display: inline-block;
            width: 150px;
        }
        input[type="text"],
        input[type="number"] {
            width: 200px;
            padding: 5px;
            border-radius: 3px;
            border: 1px solid #ccc;
        }
        button {
            padding: 8px 20px;
            background-color: #007bff;
            color: #fff;
            border: none;
            border-radius: 3px;
            cursor: pointer;
        }
        button:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Update Student Fees</h2>
        <form action="" method="POST">
            <label for="roll_no">Enter Roll Number:</label>
            <input type="text" id="roll_no" name="roll_no" required><br><br>
            <button type="submit" name="submit_roll">Search</button>
        </form>

        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_roll'])) {
            $roll_no = $_POST['roll_no'];

            // Database connection
            $servername = "localhost";
            $username = "root"; // Replace with your MySQL username
            $password = ""; // Replace with your MySQL password
            $dbname = "school_db"; // Replace with your database name

            $conn = new mysqli($servername, $username, $password, $dbname);

            // Check connection
            if ($conn->connect_error) {
                die("Connection failed: " . $conn->connect_error);
            }

            // Retrieve student details
            $sql = "SELECT * FROM students WHERE roll_no='$roll_no'";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                $row = $result->fetch_assoc();
                ?>
                <form action="" method="POST">
                    <input type="hidden" name="roll_no" value="<?php echo $roll_no; ?>">
                    <label for="fname">First Name:</label>
                    <input type="text" id="fname" name="fname" value="<?php echo $row['fname']; ?>" readonly><br><br>
                    <label for="lname">Last Name:</label>
                    <input type="text" id="lname" name="lname" value="<?php echo $row['lname']; ?>" readonly><br><br>
                    <label for="total_fees">Total Fees:</label>
                    <input type="number" id="total_fees" name="total_fees" value="<?php echo $row['total_fees']; ?>" required><br><br>
                    <label for="fees_paid">Fees Paid:</label>
                    <input type="number" id="fees_paid" name="fees_paid" value="<?php echo $row['fees_paid']; ?>" required><br><br>
                    <button type="submit" name="update">Update Fees</button>
                </form>
            <?php
            } else {
                echo "<p>No student found with the provided roll number.</p>";
            }

            $conn->close();
        }

        if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update'])) {
            $roll_no = $_POST['roll_no'];
            $total_fees = $_POST['total_fees'];
            $fees_paid = $_POST['fees_paid'];

            // Database connection
            $servername = "localhost";
            $username = "root"; // Replace with your MySQL username
            $password = ""; // Replace with your MySQL password
            $dbname = "school_db"; // Replace with your database name

            $conn = new mysqli($servername, $username, $password, $dbname);

            // Check connection
            if ($conn->connect_error) {
                die("Connection failed: " . $conn->connect_error);
            }

            // Update fees information in the database
            $sql = "UPDATE students SET total_fees = '$total_fees', fees_paid = '$fees_paid' WHERE roll_no = '$roll_no'";

            if ($conn->query($sql) === TRUE){
                echo "<script type='text/javascript'>
                  alert('Fees information updated successfully');
                  window.location.href = 'dashboard.php';
                </script>";
              }
              else{
                echo "<script type='text/javascript'>
                  alert('Error updating fees information');
                  window.location.href = 'updateFees.php';
                </script>";
              }

            $conn->close();
        }
        ?>
    </div>
</body>
</html>
