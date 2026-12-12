<?php session_start(); ?>

<?php


require_once('../config/connection.php');

$db = connectDB();


$product_id = $_GET['id'];


$query = "SELECT image FROM products WHERE id = '$product_id'";

$result = $db->query($query);


if ($result && $result->num_rows > 0) {

  $row = $result->fetch_assoc();

  $image = $row['image'];


  $targetDir = "../assets/uploads/";

   if (file_exists($targetDir . $image)) {
     unlink($targetDir . $image);

  }


  $sql = "DELETE FROM products WHERE id = '$product_id'";

  $success = $db->query($sql);


   if ($success) {


     $db->close();


    $_SESSION['success'] = "Product deleted successfully!";

     header("Location: ../admin/products.php");

  } else {


     $db->close();


    $_SESSION['error'] = "Failed to delete product!";

     header("Location: ../admin/products.php");

  }

} else {
  $db->close();


  $_SESSION['error'] = "Product not found!";

  header("Location: ../admin/products.php");

}

?>
