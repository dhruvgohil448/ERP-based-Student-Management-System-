<?php
// Start the session
session_start();
?>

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
        .section-box {
            background-color: #f8d7da;
            border-color: #f5c6cb;
            color: #721c24;
            padding: 10px;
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
        <h1>Rajiv Gandhi Institute of Technology</h1>
        <div class="dashboard">
            <div class="box">
                <div class="container">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="section-box">
                                <h2>Result</h2>
                                <a href="result.php">View Result</a>
                            </div>
                            <div class="section-box">
                                <h2>Attendance</h2>
                                <a href="attendance.php">View Attendance</a>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="section-box">
                                <h2>Certificate</h2>
                                <a href="certificate_input.php">View Certificate</a>
                            </div>
                            <div class="section-box">
                                <h2>Fees Payment</h2>
                                <a href="fees.php">Pay Fees</a>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="notice-box">
                                <h2>Notice</h2>
                                <p>Important notice will be displayed here.</p>
                                <ul>
                    <marquee direction="up" scrollamount="1">
                    <li><a href="#">1. New registration start from 20 may 2024</a></li>
                    <li><a href="#">2. UNIT TEST 2 STARTS FROM 8th APRIL</a></li>
                    <li><a href="#">3. EXAM FORM LAST DATE 10th april</a></li>
                    </marquee>
                  </ul>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="important-box">
                                <h2>Important Links</h2>
                                <p>Important information will be displayed here.</p>
                                <ul>
                <li><a href="#">Click here to visit results</a></li>
                <li><a href="#">Click here to visit results</a></li>
                <li><a href="#">Click here to visit results</a></li>
                <li><a href="#">Click here to visit results</a></li>
                <li><a href="#">Click here to visit results</a></li>
              </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12 text-center">
                <a href="logout.php" class="btn btn-danger">Logout</a>
            </div>
        </div>
    </div>
</body>
</html>
