<?php session_start(); ?>

<?php

require_once('../config/connection.php');

$db = connectDB();


$product_id = $_POST['product_id'];

$name = $_POST['pname'];

$description = $_POST['pdesc'];

$price = $_POST['pprice'];


$fileName = "";


if (!empty($_FILES["pimage"]["name"])) {

  $targetDir = "../assets/uploads/";

  $fileName = time().'_'.basename($_FILES["pimage"]["name"]);

  $targetFilePath = $targetDir . $fileName;

  $fileType = pathinfo($targetFilePath, PATHINFO_EXTENSION);
   if (move_uploaded_file($_FILES["pimage"]["tmp_name"], $targetFilePath)) {


    $query = "SELECT image FROM products WHERE id = '$product_id'";

     $result = $db->query($query);

    $row = $result->fetch_assoc();

    $currentImage = $row['image'];


       if (file_exists($targetDir . $currentImage)) {

       unlink($targetDir . $currentImage);

    }

  } else {


    $fileName = "";

  }

}


if ($fileName) {

  $sql = "UPDATE products SET name='$name', description='$description',
image='$fileName', price='$price' WHERE id='$product_id'";
} else {

  $sql = "UPDATE products SET name='$name', description='$description',
price='$price' WHERE id='$product_id'";

}


$success = $db->query($sql);

if ($success) {


  $db->close();


  $_SESSION['success'] = "Product updated successfully!!";

  header("Location: ../admin/products.php");

} else {


  $db->close();


  $_SESSION['error'] = "Something went wrong!";

  header("Location: ../admin/edit-product.php?id=$product_id");

}

?>
