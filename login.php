<?php


include('server/config.php');

if(isset($_SESSION['logged_in'])){
	header('location: Profile.php');
	exit;
}

if(isset($_POST['login_btn'])){

	$email =$_POST['email'];
	$password =md5($_POST['password']);

	$stmt = $conn->prepare("SELECT user_id, user_name, user_email, user_password FROM users WHERE user_email =? AND user_password =? LIMIT 1");
	
	$stmt->bind_param('ss',$email,$password);

	if($stmt->execute()){
		$stmt->bind_result($user_id,$user_name,$user_email,$user_password);
		$stmt->store_result();

		if($stmt->num_rows()==1){
			$row = $stmt->fetch();

			$_SESSION['user_id'] = $user_id;
			$_SESSION['user_name'] = $user_name;
			$_SESSION['user_email'] = $user_email;
			$_SESSION['logged_in'] = true;

			header('location:Profile.php?message=Logged In Successfully');
		}
		else{
			header('location:login.php?error=Could Not Verify Your Account');
		}
	}
	else{
		//error
		header('location: login.php?error=Something Went Wrong');

	}



	
}

?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Login</title>
	<link rel="stylesheet" type="text/css" href="login.css">
	<link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>

<body>
	<!-- work on this -->
	<div class="navbar">
	<a href="Project.php" style="text-decoration: none"><div class="logo"><h1>CRIMSONCRATS</h1></div></a>

	<div class="loginbox"> 
		<h1>Login</h1>
		<form id="login-form" method="POST" action="login.php">
		<p style="color:red;" class="text-center"><?php if(isset($_GET['error'])){ echo $_GET['error']; }?></p>
			
			<div class="inputBox">
				<input type="text" id="login-email" name="email"  placeholder="Email" required>
			</div>
			<div class="inputBox">
				<input type="password" id="login-password" name="password" placeholder="Password" required>
			</div>
			<!-- <div class="rememberForgot">
				<label><input type="checkbox"> Remember Me</label>
				<a href="#">Forgot Password</a>
			</div> -->
			<div class="inputBox">
				<input type="submit" class="btn" id="login-btn" name="login_btn" value="Login" required>
			</div>
			<div class="registerLink">
				<p>Don't have an account? <a href="Register.php">Sign Up</a></p>
			</div>
		</form>
		
	</div>
</body>
</html>