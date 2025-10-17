<?php


include('config.php');

?>


<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Admin Dashboard Panel</title>
    <style>
        .center-table {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
        }
        .tables {
            width: 110%;
            margin-top: 20px;
            margin-left:-200px;
        }
    </style>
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
    </nav>

    <section class="dashboard">
        <?php
        // to get user count
        $user_query = "SELECT COUNT(*) AS user_count FROM users";
        $user_result = mysqli_query($conn, $user_query);
        $user_data = mysqli_fetch_assoc($user_result);
        $user_count = $user_data['user_count'];

        // to get total orders count
        $order_query = "SELECT COUNT(*) AS order_count FROM orders";
        $order_result = mysqli_query($conn, $order_query);
        $order_data = mysqli_fetch_assoc($order_result);
        $order_count = $order_data['order_count'];

        // to get products count
        $product_query = "SELECT COUNT(*) AS product_count FROM products";
        $product_result = mysqli_query($conn, $product_query);
        $product_data = mysqli_fetch_assoc($product_result);
        $product_count = $product_data['product_count'];
        ?>
        <div class="dash-content">
            <div class="overview">
                <div class="title">
                    <span class="text">Dashboard</span>
                </div>
                <div class="box-users">
                    <ion-icon name="person-sharp" width="30" height="30"></ion-icon>
                    <h6>Users: <?php echo $user_count; ?></h6>
                </div>
                <div class="box-orders">
                    <ion-icon name="bag-sharp" width="30" height="30"></ion-icon>
                    <h6>Total Orders: <?php echo $order_count; ?></h6>
                </div>
                <div class="box-products">
                    <ion-icon name="pricetag-sharp" width="30" height="30"></ion-icon>
                    <h6>Products: <?php echo $product_count; ?></h6>
                </div>
            </div>
            <div class="productsAdmin">
                <br><br><br><br><br>
                <h6>Order Items</h6>
                <table class="tables">
                    <?php
                    $query = "SELECT * FROM order_items";
                    $query_run = mysqli_query($conn, $query);
                    ?>
                    <thead >
                        <tr>
                            <th>Order ID</th>
                            <th>Product ID</th>
                            <th>Product Name</th>
                            <th>Product Price</th>
                            <th>User ID</th>
                            <th>Order Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($query_run) > 0) {
                            while ($row = mysqli_fetch_assoc($query_run)) { ?>
                                <tr>
                                    <td><?php echo $row['order_id']; ?></td>
                                    <td><?php echo $row['product_id']; ?></td>
                                    <td><?php echo $row['product_name']; ?></td>
                                    <td><?php echo $row['product_price']; ?></td>
                                    <td><?php echo $row['user_id']; ?></td>
                                    <td><?php echo $row['order_date']; ?></td>
                                </tr>
                            <?php }
                        } else {
                            echo "No Record Found";
                        } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
</body>
</html>
