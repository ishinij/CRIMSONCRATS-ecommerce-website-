<?php
session_start();
include('config.php');

if(isset($_POST['btn_delete']))
{
    $id = $_POST['delete'];

    $query ="DELETE FROM products WHERE id='$id'";
    $query_run = mysqli_query($conn,$query);

    if($query_run)
    {
        echo "Your Data is deleted";
        header('location:products.php');
    }
}

?>