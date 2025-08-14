<?php
session_start();
if(isset($_SESSION['email'])){
    include('includes/connection.php');

    // Check if the roll number and course are submitted
    if(isset($_POST['roll_no']) && isset($_POST['course'])){
        $roll_no = mysqli_real_escape_string($connection, $_POST['roll_no']);
        $course = $_POST['course']; // Retrieve course from form

        // Query to fetch student details
        $query = "SELECT * FROM students WHERE roll_no = '$roll_no'";
        $query_run = mysqli_query($connection, $query);

        // Fetch student details
        if($row = mysqli_fetch_assoc($query_run)){
            $fname = $row['fname'];
            $lname = $row['lname'];
            $father_name = $row['father_name'];
            $dob = $row['dob'];

            // Generate certificate image
            ob_start(); // Start output buffering
            include('generate_certificatead.php'); // Include certificate generation script
            $certificate = ob_get_clean(); // Get the contents of the output buffer and clean it

            // Check if certificate already exists
            $check_query = "SELECT * FROM certificates WHERE roll_no = '$roll_no' AND course = '$course'";
            $check_result = mysqli_query($connection, $check_query);
            if(mysqli_num_rows($check_result) > 0) {
                echo "<script>alert('Certificate already saved!');</script>";
            } else {
                // Store certificate details in the database
                $certificate = mysqli_real_escape_string($connection, $certificate);
                $insert_query = "INSERT INTO certificates (roll_no, course, certificate) VALUES ('$roll_no', '$course', '$certificate')";
                $insert_result = mysqli_query($connection, $insert_query);

                if($insert_result) {
                    echo "<script>alert('Certificate saved successfully!');</script>";
                } else {
                    echo "<script>alert('Error: Unable to save certificate.');</script>";
                }
            }

            // Display certificate details
            echo "<!DOCTYPE html>
                    <html lang='en'>
                    <head>
                        <meta charset='UTF-8'>
                        <meta name='viewport' content='width=device-width, initial-scale=1.0'>
                        <title>Certificate Page</title>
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
                            
                            <!-- Print button -->
                            <button class='print-button' onclick='window.print()'>Print Certificate</button>
                        </div>
                    </body>
                    </html>";
        } else {
            // Student not found
            echo "<script type='text/javascript'>
                    alert('Student not found with Roll Number: $roll_no');
                    window.location.href = 'certificate.php';
                  </script>";
        }
    } else {
        // Redirect if the form is not submitted or incomplete
        echo "<script type='text/javascript'>
                window.location.href = 'certificate.php';
              </script>";
    }
}
else{
    echo "<script type='text/javascript'>
    window.location.href = 'certificate.php';
  </script>";
}
?>