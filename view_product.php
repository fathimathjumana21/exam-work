<?php 
  include('../config.php');
  $result=mysqli_query($conn,"select * from products");
?>

<!DOCTYPE html>
<html>
    <head>
        <title>View products</title>
    </head>
    <body>
        <h2>All Products</h2>
        <table cellpadding="10" border='1'>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Price</th>
                <th>Image</th>
            </tr>

            <?php while($row = mysqli_fetch_assoc($result)) { ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo $row['name']; ?></td>
                        <td><?php echo $row['price']; ?></td>
                        <td>
                            <img src="../assets/<?php echo $row['image']; ?>" width="100px">
                        </td>
                    </tr>
                <?php } ?>

            </table>
            
    </body>
</html>
