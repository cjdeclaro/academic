<?php
  include("connect.php");

  if(isset($_POST['fname'])){
    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $addPersonQuery = "INSERT INTO students(firstName, lastName) VALUES('$fname', '$lname')";
    executeQuery($addPersonQuery);
  }

  if(isset($_POST['btnDelete'])){
    $id = $_POST['id'];
    $deleteQuery = "DELETE FROM students WHERE studentID='$id'";
    executeQuery($deleteQuery);
  }

  $getQuery = "SELECT * FROM students";
  $result = executeQuery($getQuery);
?>

<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Bootstrap demo</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
</head>

<body>
  <div class="container my-4">
    <div class="row">
      <div class="col">
        <div class="card p-3">
          <form method="POST">
            <div class="my-3">
              <label for="fname" class="form-label">First Name</label>
              <input id="fname" type="text" class="form-control" name="fname">
            </div>
            <div class="my-3">
              <label for="lname" class="form-label">Last Name</label>
              <input id="lname" type="text" class="form-control" name="lname">
            </div>
            <div class="my-4">
              <input type="submit" class="btn btn-primary">
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
  <div class="container">
    <div class="row">
      <div class="col">
        <?php while($row = mysqli_fetch_assoc($result)) { ?>
        <div class="card my-3 shadow-sm p-3 d-flex flex-row justify-content-between align-items-center">
          <div>
            <?php echo $row['firstName']." ".$row['lastName'] ?>
          </div>
          <form method="post">
            <input name="id" value="<?php echo $row['studentID']?>" type="hidden">
            <input type="submit" name="btnDelete" class="btn btn-sm btn-outline-danger" value="Delete">
          </form>
        </div>
        <?php } ?>
      </div>
    </div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu"
    crossorigin="anonymous"></script>
</body>

</html>
