<?php
session_start();
if(isset($_SESSION['email'])){
  if(isset($_POST['register'])){
    include('includes/connection.php');

    // Function to validate if a string contains only letters
    function validateName($fname) {
      return preg_match('/^[A-Za-z]+$/', $fname);
    }

    // Sanitize input
    $roll_no = mysqli_real_escape_string($connection, $_POST['roll_no']);
    $fname = mysqli_real_escape_string($connection, $_POST['fname']);
    $lname = mysqli_real_escape_string($connection, $_POST['lname']);
    $mother_name = mysqli_real_escape_string($connection, $_POST['mother_name']);
    $father_name = mysqli_real_escape_string($connection, $_POST['father_name']);
    $dob = mysqli_real_escape_string($connection, $_POST['dob']);
    $gender = mysqli_real_escape_string($connection, $_POST['gender']);
    $category = mysqli_real_escape_string($connection, $_POST['category']);
    $mobile = mysqli_real_escape_string($connection, $_POST['mobile']);
    $class = mysqli_real_escape_string($connection, $_POST['class']);
    $address = mysqli_real_escape_string($connection, $_POST['address']);
    $status = mysqli_real_escape_string($connection, $_POST['status']);

    // Validation for names
    if (!validateName($fname) || !validateName($lname) || !validateName($mother_name) || !validateName($father_name)) {
      echo "<script type='text/javascript'>
        alert('Names should contain only alphabets.');
        window.location.href = 'student_register.php';
      </script>";
      exit(); // Stop execution if validation fails
    }

    $query = "INSERT INTO students (roll_no, fname, lname, mother_name, father_name, dob, gender, category, mobile, class, address, status) VALUES ('$roll_no', '$fname', '$lname', '$mother_name', '$father_name', '$dob', '$gender', '$category', '$mobile', '$class', '$address', '$status')";
    $query_run = mysqli_query($connection, $query);
    if($query_run){
      echo "<script type='text/javascript'>
        alert('Student registered successfully...');
        window.location.href = 'dashboard.php';
      </script>";
    }
    else{
      echo "<script type='text/javascript'>
        alert('Registration failed... Please try again.');
        window.location.href = 'student_register.php';
      </script>";
    }
  }
?>


<!DOCTYPE html>
<html lang="en" dir="ltr">
  <head>
    <meta charset="utf-8">
    <title>Student Registeration</title>
    <script type="text/javascript">
      function resetData(){
        document.getElementById('fname').value = "";
        document.getElementById('lname').value = "";
        document.getElementById('father_name').value = "";
        document.getElementById('mother_name').value = "";
        document.getElementById('dob').value = "";
        document.getElementById('gender').value = "";
        document.getElementById('category').value = "";
        document.getElementById('mobile').value = "";
        document.getElementById('class').value = "";
        document.getElementById('address').value = "";
        document.getElementById('status').value = "";
        document.getElementById('roll_no').value = "";

		function validateForm() {
      var fname = document.getElementById('fname').value;
      var lname = document.getElementById('lname').value;
      var father_name = document.getElementById('father_name').value;
      var mother_name = document.getElementById('mother_name').value;

      // Regular expression to allow only characters
      var regex = /^[A-Za-z]+$/;

      if (!fname.match(regex)) {
        alert("First name should contain only characters.");
        return false;
      }

      if (!lname.match(regex)) {
        alert("Last name should contain only characters.");
        return false;
      }

      if (!father_name.match(regex)) {
        alert("Father's name should contain only characters.");
        return false;
      }

      if (!mother_name.match(regex)) {
        alert("Mother's name should contain only characters.");
        return false;
      }

      return true;
    }
 }
    </script>
  </head>
  <body>
    <?php include('includes/header.php');?><br>
    <center><h4><u>Student Registeration Form</u></h4><br></center>
    <div class="container">
    	<p style="color:red;">Attention:- * Mark input filed are mandatory.</p>
    	<form action="" method="POST">
    		<table class="table" style="">
    			<tr>
    				<td>
    					<div class="form-group">
    					    <label for="name">First Name:-(<span style="color:red;">*</span>)</label>
    					    <input type="text" class="form-control" name="fname" placeholder="Enter Name" id="fname" required="">
      					</div>
    				</td>
            <td>
    					<div class="form-group">
    					    <label>Last Name:-(<span style="color:red;">*</span>)</label>
    					    <input type="text" class="form-control" name="lname" placeholder="Enter Last Name" id="lname" required="">
      					</div>
    				</td>
    				<td>
    					<div class="form-group">
    					    <label>Mother Name:-(<span style="color:red;">*</span>)</label>
    					    <input type="text" class="form-control" name="mother_name" placeholder="Enter Mother Name" id="mother_name" required="">
      					</div>
    				</td>
            <td>
    					<div class="form-group">
    					    <label for="name">Father Name:-(<span style="color:red;">*</span>)</label>
    					    <input type="text" class="form-control" name="father_name" placeholder="Enter Father" id="father_name" required="">
      					</div>
    				</td>
    				<td>
    					<div class="form-group">
    					    <label>Date of Birth:-(<span style="color:red;">*</span>)</label>
    					    <input type="date" class="form-control" name="dob" id="dob" required="">
      					</div>
    				</td>
    			</tr>
    			<tr>
            <td>
    					<div class="form-group">
    						<label>Gender:-(<span style="color:red;">*</span>)</label>
    						<select class="form-control" name="gender" id="gender" required="">
    	  						<option>-Select-</option>
    	  						<option>Male</option>
    	  						<option>Female</option>
    	  						<option>Transgender</option>
    						</select>
    					</div>
    				</td>
    				<td>
    					<div class="form-group">
    						<label>Category:-(<span style="color:red;">*</span>)</label>
    						<select class="form-control" name="category" id="category" required="">
    	  						<option>-Select-</option>
    	  						<option>GEN</option>
    	  						<option>OBC</option>
    	  						<option>SC</option>
    	  						<option>ST</option>
    						</select>
    					</div>
    				</td>
    				<td>
    					<div class="form-group">
    					    <label>Mobile:-(<span style="color:red;">*</span>)</label>
    					    <input type="text" class="form-control" name="mobile" placeholder="Mobile No" id="mobile" required="">
      					</div>
    				</td>
            <td>
    					<div class="form-group">
    					    <label>Class:-(<span style="color:red;">*</span>)</label>
                  <select class="form-control" name="class" id="class" required="">
      	  						<option>-Select-</option>
      	  						<option>FE</option>
      	  						<option>SE</option>
      	  						<option>TE</option>
      	  						<option>BE</option>
      					</div>
    				</td>
            <td>
    					<div class="form-group">
    					    <label>Status:-(<span style="color:red;">*</span>)</label>
                  <select class="form-control" name="status" id="status" required="">
      	  						<option>-Select-</option>
      	  						<option>Active</option>
      	  						<option>In-Active</option>
      						</select>
      					</div>
    				</td>
          </tr>
          <tr>
            <td colspan="3">
              <div class="form-group">
    					    <label>Address:-(<span style="color:red;">*</span>)</label>
    					    <textarea name="address" rows="4" cols="80" placeholder="Enter Address Here..." id="address"></textarea>
      					</div>
            </td>
            <td>
              <div class="form-group">
    					    <label>Roll No:-(<span style="color:red;">*</span>)</label>
    					    <input type="text" class="form-control" name="roll_no" placeholder="Assign Roll No." id="roll_no" required="">
      					</div>
            </td>
            <td><br><br>
              <button type="submit" class="btn btn-primary" name="register">Register</button>&nbsp;&nbsp;
              <button type="button" class="btn btn-danger" name="reset" onclick="resetData()" >Reset</button>
            </td>
          </tr>
        </form>
      </div>
  </body>
</html>
<?php
}
else{
  echo "<script type='text/javascript'>
    window.location.href = 'student_register.php';
  </script>";
}
?>