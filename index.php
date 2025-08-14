
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student Management System</title>
  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <!-- Custom CSS -->
  <style>
    body {
      background-image: url('background.jpg'); /* Assuming the background image is named background.jpg and saved in the same folder */
      background-size: cover;
      background-position: center;
      height: 100vh;
      margin: 0;
      padding-top: 20px; /* Add padding to move the title to the top of the screen */
      font-family: Arial, sans-serif;
    }
    .container {
      text-align: center;
      color: white;
    }
    h1 {
      font-size: 3rem;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      color: #FFFFFF; /* White color */
      margin-top: 10vh; /* Adjusted margin to move the title higher */
    }
    .btn {
      margin-top: 20px;
      margin-right: 10px;
      background-color: rgba(255, 255, 255, 0.7); /* Light blue color */
      color: black; /* Black color for button text */
      border: 2px solid #FFFFFF; /* White border */
      transition: all 0.3s ease-in-out;
    }
    .btn:hover {
    background-color: rgba(0, 0, 0, 0.7); /* Dark blue color on hover */
    color: #FFFFFF; /* White color for button text on hover */
  }
  </style>
</head>
<body>
<div class="container">
  <h1 style="color: rgb(181, 248, 48); font-family: 'Lucida Calligraphy', cursive;">Welcome to Student Management System</h1>
  <a href="/STUDENT_MANAGEMENT_SYSTEM/admin/index.php" class="btn btn-primary btn-lg">Admin Login</a>
  <a href="student_login.php" class="btn btn-success btn-lg">Student's Login</a>
</div>

</body>
</html>