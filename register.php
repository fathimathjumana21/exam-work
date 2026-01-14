<?php 
include "connect.php";

$alertMessage="";
$redirect="";

if (isset($_POST['submit'])) {

    $username=($_POST['username']);
    $email=($_POST['email']);
    $password=($_POST['password']);
    $Cpassword=($_POST['Cpassword']);

    if ( $username=="" || $email=="" || $password=="" || $Cpassword== ""){
        $alertMessage="All fields are required.";    
    }
    elseif ($password != $Cpassword){
        $alertMessage="password donot match.";
    }
    else{
        $check = mysqli_query($conn,"SELECT id FROM user where email='$email'");

        if (mysqli_num_rows($check)> 0){
            $alertMessage="Email already exists.";
        }
        else{
            $insert = mysqli_query($conn, "INSERT INTO user (username,email,password)
            VALUES('$username','$email','$password')");
            if ($insert){
                $alertMessage="Registration successful.";
                $redirect="login.php";
            }
        }
        }

        echo "<script> 
             alert('$alertMessage');
             ".($redirect ? "window.location.href='$redirect';" : "")."
             </script>"; 
    }
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <title>registerPage</title>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link href="register.css" rel="stylesheet">
    </head>
    <body>
    <div class="registerPage">
        <!-- <div class="forImage">
            <img src="assets\image4.jpg" alt="">
        </div> -->
       
        <form class="registerBox" method="POST">
            <h1>Sign Up</h1>

        <div class="register-box">
            <input type="name" name="username" placeholder="Username" required>
        </div>

        <div class="register-box">
            <input type="email" name="email" placeholder="Email" required>
        </div>

        <div class="register-box">
            <input type="password" name="password" placeholder="Password" required>
        </div>

        <div class="register-box">
            <input type="password" name="Cpassword" placeholder="confirmPassword" required>
        </div>

        <button type="submit" name="submit" class="signUp">Sign Up</button>
        <div class="logIn">
            <p>Already Have An Account?
            <a href="login.php">Log in</a>
        </p>
        </div>
        </form>
    </div>
    </body>
</html>