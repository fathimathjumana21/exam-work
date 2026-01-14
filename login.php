<?php 
session_start();
include 'connect.php';


$loginMessage="";
$redirect="";

if (isset($_POST['submit'])){
    $email=($_POST['email']);
    $password=($_POST['password']);

    if ($email=="" || $password==""){
        $loginMessage="all fieds are required.";
    }
    else{

        $query = mysqli_query($conn, "SELECT * FROM user WHERE email='$email' LIMIT 1");

        if(mysqli_num_rows($query) == 0){
            $loginMessage="User not found.";
        }
        else{
            $row = mysqli_fetch_assoc($query);

            if($row['password'] !== $password){
                $loginMessage="Incorrect Password.";
            }else{
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['username'] = $row['username'];
                $_SESSION['email'] = $row['email'];
                $_SESSION['role'] = $row['role'];

                if($row['role'] == 'admin'){
                    $redirect = "dashboard.php";
                }else{
                    $redirect = "index.php";
                }

                
                $loginMessage= "Login Successful.";
                $redirect="index.php";
            }
            }
        }

        echo "<script>
                alert('$loginMessage');
                ".($redirect? "window.location.href='$redirect';" : "")."
                </script>";
    }
     

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <title>Login Page</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="login.css" rel="stylesheet">
</head>
<body>

<div class="loginPage">
    <!-- <div class="forImage">
        <img src="assets\image3.jpg" >
    </div> -->

    <form class="loginBox" method="POST">
        <h1>Welcome Back</h1>
        <p class="subtitle">Please login to your account</p>

        <div class="input-box">
            <input type="email" name="email" placeholder="Email" required>
        </div>

        <div class="input-box">
            <input type="password" name="password" placeholder="Password" required>
        </div>

        <div class="forgot-link">
            <a href="#">Forgot Password?</a>
        </div>

        <button type="submit" name="submit" class="login">Login</button>
        <div class="signIn">
            <p>Do You Have An Account?
            <a href="index.php">Sign In</a>
        </p>
        </div>
    </form>
</div>

</body>
</html>