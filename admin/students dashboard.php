<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        .container {
            margin-top: 50px;
        }
        .section {
            margin-bottom: 30px;
        }
        .notice-box {
            background-color: #f8d7da;
            border-color: #f5c6cb;
            color: #721c24;
            padding: 10px;
            margin-bottom: 20px;
        }
        .important-box {
            background-color: #d1ecf1;
            border-color: #bee5eb;
            color: #0c5460;
            padding: 10px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <div class="section">
                    <h2>Result</h2>
                    <a href="result.php">View Result</a>
                </div>
                <div class="section">
                    <h2>Attendance</h2>
                    <!-- PHP code to display attendance goes here -->
                    <?php
                        // Sample PHP code to display attendance
                        echo "<p>Attendance details will be displayed here.</p>";
                    ?>
                </div>
            </div>
            <div class="col-md-6">
                <div class="section">
                    <h2>Certificate</h2>
                    <!-- PHP code to display certificate details goes here -->
                    <?php
                        // Sample PHP code to display certificate details
                        echo "<p>Certificate details will be displayed here.</p>";
                    ?>
                </div>
                <div class="section">
                    <h2>Fees Payment</h2>
                    <!-- PHP code to display fees payment details goes here -->
                    <?php
                        // Sample PHP code to display fees payment details
                        echo "<p>Fees payment details will be displayed here.</p>";
                    ?>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6">
                <div class="notice-box">
                    <h2>Notice</h2>
                    <p>Important notice will be displayed here.</p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="important-box">
                    <h2>Important</h2>
                    <p>Important information will be displayed here.</p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
