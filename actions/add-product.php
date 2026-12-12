<?php session_start(); ?>

<?php

  $description = $image = $name = "";


   require_once('../config/connection.php');

            $db = connectDB();


    $name = $_POST['pname'];

     $description = $_POST['pdesc'];

     $price = $_POST['pprice'];


     $targetDir = "../assets/uploads/";


    $fileName = time().'_'.basename($_FILES["pimage"]["name"]);

     $targetFilePath = $targetDir . $fileName;

     $fileType = pathinfo($targetFilePath,PATHINFO_EXTENSION);

    move_uploaded_file($_FILES["pimage"]["tmp_name"], $targetFilePath);
              $sql = "INSERT INTO products (name, description, image,price)
VALUES ('$name', '$description', '$fileName','$price')";

     $success =$db->query($sql);

               if($success){


       $db->close();


       $_SESSION['success'] = "Product Added successfully!!";

       header("Location:../admin/products.php");

    }

               else{


     $db->close();


    $_SESSION['error'] = "Something Went Wrong!";

     header("Location:../admin/add-product.php");

  }

?>
