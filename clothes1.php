<?php
include('server/config.php');

if(isset($_GET['product_id'])){
    
    $product_id = $_GET['product_id'];

    $stmt = $conn->prepare("SELECT * FROM  products WHERE product_id = ? ");
    $stmt->bind_param("i",$product_id);

    $stmt->execute();
    $product = $stmt->get_result();

}//if no product id was given
else{
    header('location: Project.php');

}
?>

<!doctype html>
<html>
<head>

	<meta charset="utf-8">
	<title>product</title>
	<link rel="stylesheet" type="text/css" href="clothes1.css">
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
        
        <?php while($row = $product->fetch_assoc()){ ?> 
        
        <div class="card">
            <div class="product-images">
                <img class="mainimg" src="images/<?php echo $row['product_image']; ?>" alt="Product Main Image">
                <div class="thumbnail-images">
                    <img src="images/<?php echo $row['product_image']; ?>" alt="Thumbnail Image 1">
                    <img src="images/<?php echo $row['product_image2']; ?>" alt="Thumbnail Image 2">
                    <img src="images/<?php echo $row['product_image3']; ?>" alt="Thumbnail Image 3">
                </div>
            </div>
            <div class="product-details">
                <h2 class="name"><?php echo $row['product_name']; ?></h2>
                <p class="descrip"><?php echo $row['product_description']; ?></p>
                <!-- <ul>
                    <li>Tonal belt</li>
                    <li>Notch lapels</li>
                    <li>Double-breasted six-button front</li>
                    <li>Front button closure</li>
                    <li>Tonal lining</li>
                    <li>77% wool, 23% silk</li>
                    <li>Made in Italy</li>
                </ul>
                <p class="descrip">The short blazer dress demonstrates tailoring expertise through a refined creation. Double-breasted and crafted in black wool and silk, it features a notched collar and tonal belt to delicately highlight the waist. The sleeveless dress will create a feminine and elegant look.</p>
                <p class="size">Size: L / 14 - 16 (US)</p> -->
                <p class="price">$<?php echo $row['product_price']; ?> USD</p>

            <form method="POST" action="cart.php">   
                <input type="hidden" name="product_id" value="<?php echo $row['product_id']; ?>"/>
                <input type="hidden" name="product_image" value="images/<?php echo $row['product_image']; ?>"/>
                <input type="hidden" name="product_name" value="<?php echo $row['product_name']; ?>"/>
                <input type="hidden" name="product_description" value="<?php echo $row['product_description']; ?>"/>
                <input type="hidden" name="product_price" value="<?php echo $row['product_price']; ?>"/>

                <button class="cart" type="submit" name="add_to_cart">Add to Cart</button>
                <!-- <button class="buynow"type="submit" name="buy_now">Buy Now</button> -->

            </form>
            </div>
        </div>

        
        <?php }?>
    </section>
</body>
</html>