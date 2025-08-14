<?php
session_start();

// Check if roll number and course are provided in the URL parameters
if(isset($_GET['roll_no']) && isset($_GET['course'])){
    $roll_no = $_GET['roll_no'];
    $course = $_GET['course'];

    // Establish database connection
    $servername = "localhost";
    $username = "root"; // Replace with your MySQL username
    $password = ""; // Replace with your MySQL password
    $dbname = "school_db"; // Replace with your database name

    $conn = new mysqli($servername, $username, $password, $dbname);

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Prepare and execute query to fetch student details based on roll number
    $query = "SELECT * FROM students WHERE roll_no = '$roll_no'";
    $result = $conn->query($query);

    if($result && $result->num_rows > 0){
        $row = $result->fetch_assoc();
        $fname = $row['fname'];
        $lname = $row['lname'];
        $father_name = $row['father_name'];
        $dob = $row['dob'];

        // Display certificate details
        echo "<!DOCTYPE html>
                <html lang='en'>
                <head>
                    <meta charset='UTF-8'>
                    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
                    <title>Certificate Page</title>
                    <link rel='stylesheet' href='https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css'>
                    <style>
                        body {
                            font-family: Arial, sans-serif;
                        }
                        .certificate {
                            width: 800px;
                            margin: 0 auto;
                            border: 1px solid #000;
                            padding: 20px;
                            text-align: center;
                        }
                        .certificate h2 {
                            margin-bottom: 20px;
                        }
                        .certificate p {
                            margin-bottom: 10px;
                        }
                        /* CSS for printing */
                        @media print {
                            /* Hide the button when printing */
                            .print-button {
                                display: none;
                            }
                        }
                    </style>
                </head>
                <body>
                    <div class='certificate'>
                        <h2>RAJIV GANDHI INSTITUTE OF TECHNOLOGY</h2>
                        <p>Name: $fname $lname</p>
                        <p>Roll No: $roll_no</p>
                        <p>Father's Name: $father_name</p>
                        <p>Date of Birth: $dob</p>
                        <p>Course: $course</p>
                        <p>This is to certify that <b>$fname $lname</b>
                        S/o <b>$father_name</b> has successfully completed the course of <b>$course</b> from basic to advanced and has fundamental knowledge of the subject.</p>
                        <p>Wishing him/her the very Best of luck for the future.</p>
                        <p style='text-align:right;'>Hemant Kumar Meena<br>(Head of Office)</p>
                        
                    </div>
                </body>
                </html>";
    } else {
        // Student not found
        echo "<script type='text/javascript'>
                alert('Student not found with Roll Number: $roll_no');
                window.location.href = 'certificate_input.php'; // Redirect back to the input page
              </script>";
    }

    // Close database connection
    $conn->close();
} else {
    // Redirect back to the input page if roll number and course are not provided
    header("Location: certificate_input.php");
    exit();
}
?>
