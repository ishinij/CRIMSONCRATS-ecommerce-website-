<?php


include('server/config.php'); 

//if user is already registered, then take user to the profile 
if (isset($_SESSION['logged_in'])){
	header('location: Profile.php');
	exit;
}


if(isset($_POST['register'])){

	$name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirmPassword'];

	// Check if don't passwords match
    if($password !== $confirmPassword){
        header('location:Register.php?error=Your passwords Do Not Match');
    }

	// Check password length.
    else if(strlen($password) < 7){
        header('location:Register.php?error=Password must contain at least 7 characters');
        
    }

	//if there is no error
	else{

		// Check if email already exists.
		$stmt1 = $conn->prepare("SELECT count(*) FROM users WHERE user_email=?");
		$stmt1->bind_param('s', $email);
		$stmt1->execute();
		$stmt1->bind_result($num_rows);
		$stmt1->store_result();
		$stmt1->fetch();

		//if there is a new user already registered with this email
		if($num_rows !=0){
			header('location: Register.php?error=User With This Email Already Exists');
		}

		//if no user registered with this email before
		else{

			//create new user
			$stmt = $conn->prepare("INSERT INTO users(user_name, user_email, user_password) VALUES (?, ?, ?)");
			$stmt->bind_param('sss', $name, $email, md5($password));

			//if account was created successfully
			if($stmt->execute()){
				
				$_SESSION['user_email'] = $email;
				$_SESSION['user_name'] = $name;
				$_SESSION['logged_in'] = true;

				header('location:Profile.php?register=Account Created');
			}
			//account couldn't be created
			else {
				header('location:Register.php?error=Account Creation Failed');
			}
		}
	}

}

?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Sign Up</title>
	<link rel="stylesheet" type="text/css" href="Register.css">
</head>

<body>
	<div class="registerBox"> 
		<form class="register-form" action="Register.php" method="POST">
			<p style="color:red;" ><?php if(isset($_GET['error'])){ echo $_GET['error']; }?></p>
			<h1>Sign Up</h1>
			<div class="inputBox">
				<input type="text" class="form-control	" id="register-name" name="name"  placeholder="Name" required>
			</div>
            <div class="inputBox">
				<input type="text" id="register-email" name="email"  placeholder="Email" required>
			</div>
			<div class="inputBox">
				<input type="password" id="register-password" name="password" placeholder="Password" required>
			</div>
            <div class="inputBox">
				<input type="password" id="register-confirm-password" name="confirmPassword" placeholder="Confirm Password" required>
			</div>
			<div class="inputBox">
				<input type="submit" class="btn" id="register-btn" name="register" value="Sign Up" required>
			</div>
			

            <p>By creating an account you agree to our <a href="#" style="color: rgb(255, 255, 255);" > Terms & Conditions</a> and <a href="#" style="color: rgb(255, 255, 255);">Privacy Policy</a></p>
			
		</form>
		
	</div>
    <p class="haveAccount">Already have an account? <a href="login.php" style="color: rgb(255, 255, 255);">Log in</a></p>
</body>
</html>
