<?php
require 'connection.php';

if(isset($_POST['submit'])){
$fullName = $_POST["Name"];
$number = $_POST["number"];
$email = $_POST["email"];
$password= password_hash($_POST["password"],PASSWORD_BCRYPT);

if (empty($fullName)){
  $message= "Please enter your full name";
  $messageType="error";

}
$sql = "INSERT INTO users(fullname, email, password, status, phone) VALUES ('$fullName', '$email', '$password', 1, '$number')";

if($conn->query($sql) == TRUE){
  $message = "User Registered Sucessfully";
  $messageType = 'success';
}else{
echo "Error: .$conn->error";
}
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
  <title>Register| Blog</title>
</head>

<body>
<?php 
include 'include/navbar.php'
?>

  <div class="container">
    <nav aria-label="breadcrumb" class="my-4">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
        <li class="breadcrumb-item active" aria-current="page">Register</li>
      </ol>
    </nav>


<div class="row ">
      <div class="col-lg-6 my-auto">
        <?php 
        if(!empty($message)){       ?>
            <div class="alert alert-success">
            <?= $message ?> 
            </div>
    <?php } ?>

        <div class="card">
          <div class="card-body">
            <form action="register.php" method="POST">
                <div class="mb-2 ">
                <label for="Name" class="Form-label">Name</label>
                <input type="text" class="form-control" name="Name" placeholder="Enter your Name" >
              </div>
              <div class="mb-2 ">
                <label for="Number" class="Form-label"></i>Number</label>
                <input type="number" class="form-control" name="number" placeholder="Enter your Number" >
              </div>
              <div class="mb-2 ">
                <label for="login" class="Form-label"><i class="fa-solid fa-envelope"></i>Email</label>
                <input type="email" class="form-control" name="email" placeholder="Enter your Email" >
              </div>
              <div class="mb-3">
                <label for="password"><i class="fa-solid fa-lock"></i>Password</label>
                <input class="form-control" type="password" name="password" id="password"  placeholder="Enter your Password">
              </div>
              
              <div class="form-check form-switch mb-3">
                
                  <input class="form-check-input" type="checkbox" onclick="togglePassword()" name="togglePass"> 
                  <label  class="form-check-label" for="togglePass">
                    Show Password
                  </label>
              </div>
              <div class="d-flex">
                <input type="submit" class="btn btn-primary w-50 me-2" name="submit" value="Submit">
                <input type="reset" class="btn btn-danger w-50" name="reset" value="Reset">
              </div>
            </form>
          </div>
        </div>
      </div>
      <div class="col-lg-6">
        <img src="image/register.gif" alt="Person in green striped shirt looking at smartphone displaying login screen with profile icon, username field, and password field with asterisks, standing next to potted plant in minimalist illustration style concept" class="img-fluid">
      </div>
</div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM"
    crossorigin="anonymous"></script>

</body>

</html>