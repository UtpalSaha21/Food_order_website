<?php
//authorization
//check whther the user is logged in or not
if(!isset($_SESSION['user'])) //if user is not logged in
{
    //redirect to login page with a message
    $_SESSION['no_login_message'] ="<div class='error text_center'>Please login to access admin panel.</div>";
    //redirect to login page
    header('location:'.SITEURL.'admin/login.php');
}
?>