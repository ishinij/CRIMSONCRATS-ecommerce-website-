<?php
session_start();

if(!isset($_SESSION['logged_in'])){
    header('Location: login.php');  

}


if(isset($_GET['logout'])){
    if(isset($_SESSION['logged_in'])){
        unset($_SESSION['logged_in']);
        unset($_SESSION['user_name']);
        unset($_SESSION['user_id']);
        unset($_SESSION['user_email']);
        header('location: login.php');
		exit;

    }
}
?>

<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Profile</title>
	<link rel="stylesheet" type="text/css" href="Profile.css">
</head>

<body>

	<div class="navbar">
		<a href="Project.php" style="text-decoration: none"><div class="logo"><h1>CRIMSONCRATS</h1></div></a>
		<ul>
			<li><a href="login.php">Login</a></li>
			<li><a href="Register.php">Sign UP</a></li>
			<li><a href="about.php">About Us</a></li>
			<li><a href="cart.php">Cart</a></li>
			<li><a href="Profile.php">profile</a></li>
		</ul>
	</div>
	<hr>

        <div class="Details">
            <h1>User Profile</h1>
			<form id="form">
				<label for="name">Name: </label><br>
				<p><?php if(isset($_SESSION['user_name'])){ echo $_SESSION['user_name']; } ?></p>
				<br>
				<label for="email">E-mail</label><br>
				<p><?php if(isset($_SESSION['user_email'])){ echo $_SESSION['user_email']; } ?></p>
				<br>
				<br>
				<div class="btn">
        			<button><a href="Profile.php?logout=1">Log Out</a></button>
    			</div>
				

			</form>
        </div>

</body>
</html>