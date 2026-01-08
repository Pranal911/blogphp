<?php
require 'connection.php';
if (isset($_GET['category_id'])) {
        $catId = $_GET['category_id'];

$selectQuery = "SELECT category_id, image FROM categories WHERE category_id=$catId";
$results = mysqli_query($conn, $selectQuery);
if (mysqli_num_rows($results)>0) {
    $row = mysqli_fetch_assoc($results);
    $imageName = $row['image'];
    $imagePath = "uploads/category/" . $imageName;
    if (!empty($imageName) && file_exists($imagePath)) {
        unlink($imagePath);
    }
    $deleteQuery = "DELETE FROM categories WHERE category_id = $catId";
    if (mysqli_query($conn, $deleteQuery) === TRUE) {
        echo "Category Deleted Successfully.";
        header("Location: category-list.php");
    }
}else{
    echo "Category not found.";
}
}


?>