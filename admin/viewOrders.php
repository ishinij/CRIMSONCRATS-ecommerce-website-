<?php

include('config.php');
?>
<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <title>Admin Dashboard Panel</title>
    <style>
        .center-table {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
        }
        .tables {
            width: 80%;
            margin-top: 40px;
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
                    <span>View Orders</span>
                </a>
                <a href="addproduct.php">
                    <i class="iClass"></i>
                    <span>Add product </span>
                </a>
            </li>
        </div>
    </nav>
    <div class="productsAdmin center-table">
        <h6 style="margin-left:-200px;">View Orders</h6>
        <table class="tables table table-striped table-bordered">
            <?php
            $query = "SELECT * FROM orders";
            $query_run = mysqli_query($conn, $query);
            ?>
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Order Cost</th>
                    <th>Order Status</th>
                    <th>User ID</th>
                    <th>User Phone Number</th>
                    <th>Order Date</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($query_run) > 0) {
                    while ($row = mysqli_fetch_assoc($query_run)) { ?>
                        <tr>
                            <td><?php echo $row['order_id']; ?></td>
                            <td><?php echo $row['order_cost']; ?></td>
                            <td><?php echo $row['order_status']; ?></td>
                            <td><?php echo $row['user_id']; ?></td>
                            <td><?php echo $row['user_phone']; ?></td>
                            <td><?php echo $row['order_date']; ?></td>
                        </tr>
                    <?php }
                } else {
                    echo "<tr><td colspan='6'>No Record Found</td></tr>";
                } ?>
            </tbody>
        </table>
    </div>
</body>
</html>
