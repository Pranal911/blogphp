<html>     
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    </html>
<?php
session_start();
if (!isset($_SESSION['isLogin'])==true) {
    header("Location: login.php");
exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
  <title>Dashboard</title>
</head>
<body>
<?php include 'include/navbar.php'; ?>
<div class="container my-5">
  <div class="row">
<?php include 'include/sidebar.php'; ?>
<div class="col-lg-9">
                <div class="alert alert-primary">
                    Welcome to your Dashboard, <?= htmlspecialchars($_SESSION['name']) ?>!
                </div>
                
                <div class="d-flex">
                    <a href="post-list.php" class="btn btn-success me-2">Create New Post</a>
                    <a href="manage-posts.php" class="btn btn-primary me-2">Manage Posts</a>
                    <a href="user-list.php" class="btn btn-warning">Manage Users</a>
                </div>
                
             </div>
</div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM"
    crossorigin="anonymous"></script>
</body>
</html>
