<?php

session_start();

if(!empty($_SESSION['cart']) && isset($_POST['checkout'])){


}else{

    header('location:Project.php');
}


?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Checkout</title>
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
        <h2>Check Out</h2>
        <div class="card">
            <form id="checkout-form" method="POST" action="server/place_order.php">
                <div class="inputBox">
                    <input type="text" name="name" class="form-control" id="checkout-name" placeholder="Name" required/>
                </div>
                <div class="inputBox">
                    <input type="tel" name="phone" class="form-control" id="checkout-phone" placeholder="Phone" required/>
                </div>
                <div class="inputBox">
                    <input type="email" name="email" class="form-control" id="checkout-email" placeholder="Email" required/>
                </div>
                <div class="inputBox">
                    <input type="text" name="city" class="form-control" id="checkout-city" placeholder="City" required/>
                </div>
                <div class="inputBox">
                    <input type="text" name="address" class="form-control" id="checkout-address" placeholder="Address" required/>
                </div>
                <p class="total-amount">Total amount: $<?php echo $_SESSION['total'];?> USD</p>
                <button type="submit" name="place_order" id="checkout-btn" class="btn">Proceed to Pay</button>
            </form>
        </div>
    </div>
</body>
</html>
