<html>     
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    </html>
<?php
session_start();
require 'connection.php';
if (!isset($_SESSION['isLogin'])==true) {
    header("Location: login.php");
exit;
}

$sql ="SELECT * FROM categories order by category_id desc";
$results= mysqli_query($conn,$sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
  <title>Categories</title>
</head>
<body>
<?php include 'include/navbar.php'; ?>
<div class="container my-5">
  <div class="row">
<?php include 'include/sidebar.php'; ?>
<div class="col-lg-9"> 
    <a href="category-create.php" class="btn btn-primary">Create Category</a>
<table class="table">
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">Image</th>
      <th scope="col">Name</th>
      <th scope="col">Slug</th>
      <th scope="col">Action</th>
    </tr>
  </thead>
  <tbody>
    <?php if(mysqli_num_rows($results)>0){
        $i=1;
        while ($category = mysqli_fetch_assoc($results)){
        ?>
    <tr>
      <th scope="row"><?= $i++ ?></th>
      <td> <?= $category['image'] ?> </td>
      <td> <?= $category['name'] ?></td>
      <td> <?= $category['slug'] ?></td>
      <td> 
        <a href="category-edit.php?id=<?=$category['category_id']?>" class="btn btn-primary btn-sm"> Edit </a> 
        <a href="category-delete.php?id=<?=$category['category_id']?>" class="btn btn-danger btn-sm"> Delete </a> 
     </td>
    </tr>
    <?php }}?>
  </tbody>
</table>
</div>
  </div>
</div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM"
    crossorigin="anonymous"></script>
</body>
</html>
