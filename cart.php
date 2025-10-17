<?php
session_start();

if (isset($_POST['add_to_cart'])) {

    // If user has already added a product to the cart
    if (isset($_SESSION['cart'])) {
        $product_array_ids = array_column($_SESSION['cart'], 'product_id');

        // If product has already been added to cart or not
        if (!in_array($_POST['product_id'], $product_array_ids)) {

            $product_id = $_POST['product_id'];    

            $product_array = array(
                'product_id' => $_POST['product_id'],
                'product_image' => $_POST['product_image'],
                'product_name' => $_POST['product_name'],
                'product_description' => $_POST['product_description'],
                'product_price' => $_POST['product_price']
            );

            $_SESSION['cart'][$product_id] = $product_array;

            // Product already been added
        } else {
            echo '<script>alert("Product was already added to the cart!");</script>';
        }

        // If this is the 1st product
    } else {
        $product_id = $_POST['product_id'];
        $product_image = $_POST['product_image'];
        $product_name = $_POST['product_name'];
        $product_description = $_POST['product_description'];
        $product_price = $_POST['product_price'];

        $product_array = array(
            'product_id' => $product_id,
            'product_image' => $product_image,
            'product_name' => $product_name,
            'product_description' => $product_description,
            'product_price' => $product_price
        );

        $_SESSION['cart'][$product_id] = $product_array;
    }
    //calculate total
    calculateTotalCart();

//remove product from the cart
}else if(isset($_POST['remove_product'])){
    $product_id=$_POST['product_id'];
    unset($_SESSION['cart'][$product_id]);

    //calculate total
    calculateTotalCart();
}

function calculateTotalCart(){
    $total = 0;
    foreach($_SESSION['cart'] as $key => $value){
        $product = $_SESSION['cart'][$key];
        $price = $product['product_price'];
        $total = $total + $price;
    }
    $_SESSION['total'] = $total;
}
?>

<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Cart</title>
    <link rel="stylesheet" type="text/css" href="cart.css">
</head>
<body>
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
    <div class="search">
        <input type="text" placeholder="Search" class="searchbar">
        <button type="submit" class="searchbtn">Search</button>
    </div>
    <p class="shoppingcart">Shopping Cart</p>

    <div class="cart-content">
        <?php if (isset($_SESSION['cart']) && count($_SESSION['cart']) > 0) { ?>
            <?php foreach($_SESSION['cart'] as $key => $value){ ?>
                <div class="card">
                    <div class="product-image">
                        <img class="mainimg" src="<?php echo $value['product_image']; ?>" alt="Product Main Image">
                    </div>
                    <div class="product-details">
                        <h2 class="name"><?php echo $value['product_name']; ?></h2>
                        <p class="descrip"><?php echo $value['product_description']; ?></p>
                        <p class="price">$<?php echo $value['product_price']; ?> USD</p>

                        <form method="POST" action="cart.php">
                            <input type="hidden" name="product_id" value="<?php echo $value['product_id']; ?>"/>
                            <input type="submit" name="remove_product" class="remove-btn" value="Remove">
                        </form>
                    </div>
                </div>
            <?php } ?>
        <?php } else { ?>
            <div class="empty-card"><h2>YOUR CART IS CURRENTLY EMPTY</h2></div>
        <?php } ?>

        <div class="card2">
            <p class="total">Total: </p>
            <p class="usd">$<?php echo isset($_SESSION['total']) ? $_SESSION['total'] : '0'; ?> USD</p>
            <?php if (isset($_SESSION['cart']) && count($_SESSION['cart']) > 0) { ?>
                <form method="POST" action="checkout.php">
                    <input type="hidden" name="product_id" value="<?php echo $value['product_id']; ?>">
                    <input type="submit" class="btn checkout-btn" value="Proceed to Checkout" name="checkout">
                </form>
            <?php } ?>
        </div>
    </div>
</body>
</html>
