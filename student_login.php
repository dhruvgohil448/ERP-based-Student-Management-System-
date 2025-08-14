<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <style>
    body {
      background-image: url('background.jpg'); /* Assuming the background image is named background.jpg and saved in the same folder */
      background-size: cover;
      background-position: center;
      height: 100vh;
      margin: 0;
      display: flex;
      justify-content: center;
      align-items: center;
    }
    .container {
      text-align: center;
      color: white;
    }
    h1 {
      font-size: 3rem;
    }
    .form-group {
      margin-bottom: 20px;
    }
    .form-group label {
      font-size: 1.2rem;
      color: #FFFFFF;
    }
    .container {
            width: 300px;
            margin: 0 auto;
            margin-top: 100px;
        }
        input[type="text"], input[type="password"] {
            width: 100%;
            padding: 10px;
            margin: 5px 0;
        }
        input[type="submit"] {
            width: 100%;
            padding: 10px;
            margin-top: 10px;
            background-color: #4CAF50;
            color: white;
            border: none;
            cursor: pointer;
        }
        input[type="submit"]:hover {
            background-color: #45a049;
        }
        .error {
            color: red;
            margin-bottom: 10px;
        }
  </style>
</head>
<body>
    <div class="container">
        <h2>Login</h2>
        <p>Please fill in your credentials to login.</p>
        <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>">
            <label>Email</label>
            <input type="text" name="email" placeholder="Email" required>
            <label>Password</label>
            <input type="password" name="password" placeholder="Password" required>
            <input type="submit" value="Login">
        </form>
        <?php
            session_start();
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                // Check login credentials
                $email = "student_rgit@gmail.com"; // Change this to your desired email
                $password = "rgit@123"; // Change this to your desired password
                if ($_POST["email"] == $email && $_POST["password"] == $password) {
                    $_SESSION["loggedin"] = true;
                    header("Location: dashboard.php");
                    exit;
                } else {
                    echo '<div class="error">Invalid email or password.</div>';
                }
            }
        ?>
    </div>
</body>
</html>
