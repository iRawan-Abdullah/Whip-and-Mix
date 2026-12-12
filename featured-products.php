<?php require_once('config/connection.php');

          $db = connectDB();

            $sql = "SELECT * FROM products LIMIT 3";
             $result =$db->query($sql);

                  // Loop through the query results and output each row as a table row

           while ($row = mysqli_fetch_assoc($result)) {

             echo '<div class="cake-div">';

             echo '<img src="assets/uploads/'.$row['image'].'" alt="'.$row['name'].'"
style="width:100%; height:200px">';

             echo '<h2><b>' . $row['name'] .'</b></h2>';

             echo '<p>' . $row['description'] .'</p><br>';

             echo '<p class="text-muted"> Price: '.$row['price'].'</p>';

             echo "</div>";

          }

        ?>
