<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>clothes</title>
    <link rel="stylesheet" type="text/css" href="clothes.css">
</head>

<body>

    <section class="section">
        
        <div class="navbar">
			<a href="Project.php" style="text-decoration: none"><div class="logo"><h1>CRIMSONCRATS</h1></div></a>
			<ul>
				<li><a href="login.php">Login</a></li>
				<li><a href="Register.php">Sign UP</a></li>
				<li><a href="about.html">About Us</a></li>
				<li><a href="cart.php">Cart</a></li>
				<li><a href="Profile.html">Profile</a></li>
			</ul>
		</div>
		<hr>
		<div class="search">
			<input type="text" placeholder="Search..." class="searchbar">
			<button type="submit" class="searchbtn">Search</button>
		</div>


        <div class="products">

        <?php
        include('server/config.php');

        $stmt = $conn->prepare("SELECT * FROM  products WHERE product_category = 'accessories'");

        $stmt->execute();

        $clothes_products = $stmt->get_result();
        ?>

            <?php while($row = $clothes_products->fetch_assoc()){?>
                <div class="card">
                    <div class="img"><a href="clothes1.php?product_id=<?php echo $row['product_id'];?>"><img src="images/<?php echo $row['product_image']; ?>" alt=""></div>
                    <div class="descrip"><?php echo $row['product_name']; ?></a></div>
                    <div class="box">
                        <div class="price">$<?php echo $row['product_price']; ?> USD</div>
                        <a class = "buy-btn" href="<?php echo "clothes1.php?product_id=".$row['product_id']; ?>">Buy Now</a>
                        
                    </div>
                    
                </div>
            <?php } ?>
            
            
            
        </div>
    </section>
</body>
</html>
