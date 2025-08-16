<?php
//include constants.php here
    include('../config/constants.php');
//get the id of the admin to be deleted
    $id = $_GET['id'];

//create sql query to delete admin
    $sql = "DELETE FROM admin WHERE id = $id";

//Execute sql query
    $res = mysqli_query($conn,$sql);

//check the query executed successfully or not
    if($res==true)
    {
        //executed successfully and admin deleted
        $_SESSION['delete'] = "<div class='success'>Admin deleted successfully.</div>";
        header('location:'.SITEURL.'admin/manage_admin.php');
    }
    else
    {
        //execution failed
        $_SESSION['delete'] = "<div class='error'>Admin deleted failed.Try again later.</div>";
        header('location:'.SITEURL.'admin/manage_admin.php'); 
    }
//redirect to manage admin page with the message (success or error)

?>