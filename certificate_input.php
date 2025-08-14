<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enter Roll Number and Course</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
    <div class="container">
        <h1>Enter Roll Number and Course</h1>
        <form method="post" action="certificate_generation.php">
            <div class="form-group">
                <label for="roll_no">Roll Number:</label>
                <input type="text" class="form-control" id="roll_no" name="roll_no" required>
            </div>
            <div class="form-group">
                <label for="course">Course:</label>
                <input type="text" class="form-control" id="course" name="course" required>
            </div>
            <button type="submit" class="btn btn-primary">Generate Certificate</button>
        </form>
    </div>
</body>
</html>
