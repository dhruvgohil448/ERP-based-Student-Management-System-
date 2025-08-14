<?php
session_start();
if(isset($_SESSION['email'])){
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
  <head>
    <meta charset="utf-8">
    <title>All Students</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <script type="text/javascript" src="bootstrap/js/bootstrap.min.js"></script>
    <!-- CSS Files -->
    <link rel="stylesheet" href="css/styles.css">
  </head>
  <body>
    <div class="row">
      <div class="col-md-12"><br>
        <center><h4><u>List of All Students</u></h4></center><br>
        <!-- Add a form for searching by class -->
        <form method="GET" action="<?php echo $_SERVER['PHP_SELF']; ?>">
          <label for="class">Select Class:</label>
          <select name="class" id="class">
            <option value="all">All</option> <!-- Option to display all students -->
            <option value="FE">FE</option>
            <option value="SE">SE</option>
            <option value="TE">TE</option>
            <option value="BE">BE</option>
            <!-- Add more options for other classes as needed -->
          </select>
          <button type="submit">Search</button>
        </form>
        <table class="table">
          <tr>
            <th>S.No</th>
            <th>First Name</th>
            <th>Last Name</th>
            <th>Mother's Name</th>
            <th>Father's Name</th>
            <th>Roll no</th>
            <th>DOB</th>
            <th>Gender</th>
            <th>Category</th>
            <th>Mobile</th>
            <th>Class</th>
            <th>Status</th>
            <th>Address</th>
          </tr>
          <?php
            include('includes/connection.php');
            // Check if class is selected
            $class_filter = isset($_GET['class']) ? $_GET['class'] : 'all';
            // Modify the query based on the selected class
            if($class_filter == 'all') {
              $query = "SELECT * FROM students";
            } else {
              $query = "SELECT * FROM students WHERE class = '$class_filter'";
            }
            $query_run = mysqli_query($connection, $query);
            $sno = 1;
            while($row = mysqli_fetch_assoc($query_run)){
              ?>
                <tr>
                  <td><?php echo $sno; $sno = $sno + 1; ?></td>
                  <td><?php echo $row['fname']; ?></td>
                  <td><?php echo $row['lname']; ?></td>
                  <td><?php echo $row['mother_name']; ?></td>
                  <td><?php echo $row['father_name']; ?></td>
                  <td><?php echo $row['roll_no']; ?></td>
                  <td><?php echo $row['dob']; ?></td>
                  <td><?php echo $row['gender']; ?></td>
                  <td><?php echo $row['category']; ?></td>
                  <td><?php echo $row['mobile']; ?></td>
                  <td><?php echo $row['class']; ?></td>
                  <td><?php echo $row['status']; ?></td>
                  <td><?php echo $row['address']; ?></td>
                </tr>
            <?php
          }
        ?>
        </table>
      </div>
    </div>
  </body>
</html>
<?php
}
else{
  echo "<script type='text/javascript'>
    window.location.href = 'index.php';
  </script>";
}
?>
