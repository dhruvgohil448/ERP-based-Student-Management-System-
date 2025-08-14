<?php
session_start();
if(isset($_SESSION['email']))
{
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
  <meta charset="utf-8">
  <?php include('includes/header.php'); ?>
  <title>Generate Certificate</title>
</head>
<body>
  <div class="container">
    <div class="row">
      <div class="col-md-12">
        <h2 class="text-center mb-4">Generate Certificate of a Student</h2>
        <div class="row">
          <div class="col-md-6 offset-md-3">
            <form action="print_Certificate.php" method="post">
              <div class="form-group">
                <label for="roll_no">Roll No:</label>
                <input type="text" class="form-control" id="roll_no" name="roll_no" placeholder="Enter Roll No...">
              </div>
              <div class="form-group">
                <label for="course">Course:</label>
                <input type="text" class="form-control" id="course" name="course" placeholder="Enter Course...">
              </div>
              <button type="submit" class="btn btn-primary">Generate Certificate</button>
            </form>
          </div>
        </div>
      </div>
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
