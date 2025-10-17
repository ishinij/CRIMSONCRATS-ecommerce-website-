
<?php




include('config.php');


?>

<!DOCTYPE html>
<html>
<head>
	
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
	
    <title>Admin Dashboard Panel</title>
	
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
		<div class="productsAdmin">
            <h6>Product Details</h6>
            <table class="tables">

                <?php

                  $query ="SELECT * FROM products";
                  $query_run = mysqli_query($conn,$query);
                ?>


                <thead>
                  <tr>
                    <th>Product ID</th>
                    <th>Product Name</th>
                    <th>Category</th>
                    <th>price</th>
                    <th> Status</th>
                  </tr>
                </thead>
                <tbody>

                <?php if(mysqli_num_rows($query_run)>0){
                    while($row = mysqli_fetch_assoc($query_run))
                    {
                        ?>


                  <tr>
                    <td><?php echo $row['product_id'];?></td>
                    <td><?php echo $row['product_name'];?></td>
                    <td><?php echo $row['product_category'];?></td>
                    <td><?php echo $row['product_price'];?></td>
                    <td>
                        <form action="products.php" method="post">
                            <input type="hidden" name="delete" value="<?php echo $row['product_id'];?>">
                         <button type="submit" class="btn_delete" name="btn_delete" style="border-radius:8px;">DELETE</button>

                          <?php
                             if(isset($_POST['btn_delete']))
                             {
                                 $id = $_POST['delete'];
                             
                                 $query ="DELETE FROM products WHERE product_id='$id'";
                                 $query_run = mysqli_query($conn,$query);
                             
                                 if($query_run)
                                 {
                                     echo "Your Data is deleted";
                                     header('location:products.php');
                                 }
                             }
                             
                             ?>
                          
                        </form>
                    </td>
                </tr>

                <?php 
                   }
                   
                }else
                {
                    echo "No Record Found";
                }?>
               </tbody>
            </table>

</body>
</html>