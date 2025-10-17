<?php 


include('config.php'); 

if(isset($_POST['create_product'])){
    $product_name = $_POST['name'];
    $product_description = $_POST['description'];
    $product_price = $_POST['price'];
    $product_special_offer = $_POST['offer'];
    $product_category = $_POST['category'];

    //insert imabe
    $image = $_FILES['image']['tmp_name'];

    //Image name
    $product_image = basename($_FILES['image']['name']);

    //Upload image
    $target_dir = "../Web page/Products/";
    $target_file = $target_dir . $product_image;

    if(move_uploaded_file($image, $target_file)) {
        $stmt = $conn->prepare("INSERT INTO products (product_name, product_description, product_price, product_image, product_category)
        VALUES (? , ? , ? , ? , ?)");

        $stmt->bind_param('ssiss', $product_name, $product_description, $product_price, $product_image, $product_category);

        if($stmt->execute()){
            header('location: products.php?product_created=Product has been added successfully');
        } else {
            header('location: products.php?product_failed=Error occurred, try again');
        }
    } else {
        header('location: products.php?product_failed=Error uploading image');
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="addproducts.css">
    <link rel="stylesheet" href="style.css">
    <title>Add product</title>
</head>
<body>

<nav>
		
        
    <div class="logo-name">	
    <p class="logo">CRIMSONCRATS</p>
		</div>

        <div class="menu-items">
        <li class="nav-links">
                <a href="index.php">
                    <i class="iClass"></i>
                    <span>Dashboard</span>
                </a>
                <a href="products.php">
                    <i class="iClass"></i>
                    <span>Products</span>
                </a>
                <a href="manageusers.php">
                    <i class="iClass"></i>
                    <span>Manage Users</span>
                </a>
                <a href="viewOrders.php">
                    <i class="iClass"></i>
                    <span>View Orders </span>
                </a>
                <a href="addproduct.php">
                    <i class="iClass"></i>
                    <span>Add product </span>
                </a>
                
                
</li>
    
        </div>
        </div>
        </nav>

<section class="dashboard-section">

    <div class="dashboard-content">
        <div class="product-container mt-5">
            <div class="overview-section">
                <div class="title custom-flex-center">
                    <h1>Add Product</h1>
                </div>
            </div>

            <form enctype="multipart/form-data" method="POST" action="addproduct.php" class="custom-form">
                <div class="form-group">
                    <label for="title" class="form-label">Product name</label>
                    <input type="text" class="form-control" id="title" name="name" placeholder="Enter product name">
                </div>
                <div class="form-group">
                    <label for="description" class="form-label">Description</label>
                    <input type="text" class="form-control" id="description" name="description" placeholder="Enter product description">
                </div>

                <div class="form-row">
                    <div class="form-col">
                        <label for="price" class="form-label">Price</label>
                        <input type="text" class="form-control" id="price" name="price" placeholder="Enter product price">
                    </div>
                </div>

                <div class="form-group">
                    <label for="category" class="form-label">Category</label>
                    <select class="form-select" id="category" name="category">
                        <option selected>Choose category</option>
                        <option value="drones">clothes</option>
                        <option value="drones">bags</option>
                        <option value="accessories">accessories</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="image" class="form-label">Image</label>
                    <input type="file" class="form-control" id="image" name="image">
                </div>

                <button type="submit" class="custom-btn" name="create_product">Add Product</button>
            </form>
        </div>
    </div>
</section>
    
</body>
</html>
