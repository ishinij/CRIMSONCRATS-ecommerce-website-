<?php

session_start();

?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Payment</title>
    <link rel="stylesheet" type="text/css" href="checkout.css">
</head>
<body>
    <div class="banner">
        <div class="navbar">
            <a href="Project.php" style="text-decoration: none">
                <div class="logo"><h1>CRIMSONCRATS</h1></div>
            </a>
            <ul>
                <li><a href="login.php">Login</a></li>
                <li><a href="Register.php">Sign UP</a></li>
                <li><a href="about.html">About Us</a></li>
                <li><a href="cart.php">Cart</a></li>
                <li><a href="Profile.html">Profile</a></li>
            </ul>
        </div>
        <hr>
    </div>
    <div class="checkout-form">
        <h2>Payment</h2>
        <div class="card">
            <p><?php echo $_GET['order_status'];?></p>
            <p>TOTAL PAYMENT: $<?php echo $_SESSION['total'];?> USD</p>
            <input class="btn" type="submit" value="Pay Now"/>
        </div>
    </div>
</body>
</html>
