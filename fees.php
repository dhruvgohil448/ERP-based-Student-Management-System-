<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fees Payment</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>

<div class="container">
    <h2 class="text-center mb-4">Fees Payment</h2>

    <form method="post">
        <div class="form-group">
            <label for="search">Search by Roll Number or Name:</label>
            <input type="text" class="form-control" id="search" name="search" placeholder="Enter Roll Number or Name">
        </div>
        <button type="submit" class="btn btn-primary">Search</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["search"])) {
        // Database connection
        $servername = "localhost";
        $username = "root"; // Replace with your MySQL username
        $password = ""; // Replace with your MySQL password
        $dbname = "school_db"; // Replace with your database name

        // Create connection
        $conn = new mysqli($servername, $username, $password, $dbname);

        // Check connection
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        // Sanitize user input
        $search = mysqli_real_escape_string($conn, $_POST["search"]);

        // Query to fetch student details
        $sql = "SELECT * FROM students WHERE roll_no = '$search' OR fname LIKE '%$search%' OR lname LIKE '%$search%'";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            // Output data of each row
            while ($row = $result->fetch_assoc()) {
                // Calculate remaining fees
                $remaining_fees = $row["total_fees"] - $row["fees_paid"];

                echo "<h4>Student Details:</h4>";
                echo "<p><strong>Name:</strong> " . $row["fname"] . " " . $row["lname"] . "</p>";
                echo "<p><strong>Roll No:</strong> " . $row["roll_no"] . "</p>";
                echo "<p><strong>Total Fees:</strong> $" . $row["total_fees"] . "</p>";
                echo "<p><strong>Fees Paid:</strong> $" . $row["fees_paid"] . "</p>";
                echo "<p><strong>Remaining Fees:</strong> $" . $remaining_fees . "</p>";

                // Generate QR code for Google Pay with payment details
                $amount = $remaining_fees;
                $qr_data = "https://pay.google.com/gp/v/gp-tpc-qr?link=https://example.com/payment?amount=$amount"; // Replace with your payment link
                echo "<img src='https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=$qr_data' alt='Google Pay QR Code'>";
                echo "<br><br>";
                echo "<button type='button' class='btn btn-primary' onclick='printReceipt()'>Print Receipt</button>";
            }
        } else {
            echo "No student found with Roll Number or Name: $search";
        }
        $conn->close();
    }
    ?>

</div>

<script>
function printReceipt() {
    window.print();
}
</script>

</body>
</html>
