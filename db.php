<?php
include "connect.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
</head>
<body>
    <h1>Admin Dashboard</h1>
    <p> Welcome, <?php echo $_SESSION['username']; ?></p>

    <ul> 
        <li><a href="users.php">Manage Users</a></li>
        <li><a href="logout.php">Logout</a></li>
    </ul>
    
</body>
</html>