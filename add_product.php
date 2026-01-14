<?php
include('..config.php');

if (isset($_POST['submit'])){
    $name=$_POST['name'];
    $price=$_POST['price'];

    $image=$_FILES['image']['name'];
    $tmp=$_FILES[;image]['temp_name'];

    move_uploaded_file($tmp,"../product_images/$image");

    $quer="insert into products (product_name,product_price,product_image)
    values('$name','$price','$image')";
    mysqli_query($con,$quer);

}
 ?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <title>Add Product</title>
    </head>
    <body>
        <h2>Add New Flower</h2>
        <form  method='post' enctype="multipart/form-data">
            <input type="text" name="name" placeholder="Product Name">
            <input type="number" name="price" placeholder="Product Price">
            <input type="file" name="image">
            <input type="submit" name="submit" value="Add Product">
        </form>
    
    </body>
</html>