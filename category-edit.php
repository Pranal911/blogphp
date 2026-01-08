<html>     
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    </html>
<?php
session_start();
require "connection.php";
if (!isset($_SESSION['isLogin'])==true) {
    header("Location: login.php");
exit;
}
$catId = $_GET['id'];
$selectQuery = "SELECT * FROM categories WHERE category_id='$catId'";
$results=mysqli_query($conn,$selectQuery);
    $category = mysqli_fetch_assoc($results);


if(isset($_POST['Save'])){
    $name = $_POST["name"];
    $slug = $_POST["slug"];

    if(empty($name) && empty($slug)){
        $message = "Please enter name and slug";
        $messageType = 'danger';
    }else{
        $sql = "INSERT INTO categories(name,slug) VALUES ('$name', '$slug')";
        if($conn->query($sql) == TRUE){
          $message = "Category Created Sucessfully";
          $messageType = 'success';
        }else{
        echo "Error: .$conn->error";
        }        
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
  <title>Create Category</title>
</head>
<body>
<?php include 'include/navbar.php'; ?>
<div class="container my-5">
  <div class="row">
<?php include 'include/sidebar.php'; ?>
            <div class="col-lg-9">
            <?php if(!empty($message)){?>
            <div class="alert alert-<?= $messageType ?>">
            <?= $message ?> 
            </div> <?php } ?>
                <div class="card">
                <div class="card-body">
                <form action="category-create.php" method="post">
                <div class="mb-3">
                    <label for="name">Name</label>
                    <input type="text" class="form-control" name="name" placeholder="Category Name" value="<?=$category['name']?>">
                    <label for="slug">Slug</label>
                    <input type="text" class="form-control" name="slug" placeholder="Category Slug">
                    <label for="image">Image</label>
                    <input type="file" class="form-control" name="image" placeholder="Category Image">
                </div>
                <input type="submit" value="Save" name="Save" class="btn btn-primary">
                </form>
    </div>
</div>
  </div>
</div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM"
    crossorigin="anonymous"></script>
</body>
</html>
