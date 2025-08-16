<?php

    //include constants
    include('../config/constants.php');

    if(isset($_GET['id']) && isset($_GET['image_name']))
    {
        //delete the data
        //1.get id and image_name
        $id = $_GET['id'];
        $image_name = $_GET['image_name'];

        //2.delete image if avaiable
        //check whether the image available or not if available then delete it
        if($image_name!="")
        {
            //image is available
            //get the path 
            $path = "../images/food/".$image_name;

            //remove image file from folder
            $remove = unlink($path);

            //check whether the image is removed or not
            if($remove==false)
            {
                //failed message and redirect to manage food page
                $_SESSION['upload']="<div class='error'>Failed to remove image</div>";
                header('location:'.SITEURL.'admin/manage_food.php');
                //end the process
                die();
            }
        }

        //3.delete food from database
        //create sql query to delete
        $sql = "DELETE FROM food WHERE id=$id";

        //execute the query
        $res = mysqli_query($conn,$sql);

        //check whether query executed successfully or not and then display message
        //4.redirect to manage food page with a message
        if($res==true)
        {
            //success message and redirect
            $_SESSION['delete']="<div class='success'>Food deleted successfully</div>";
            header('location:'.SITEURL.'admin/manage_food.php');
        }
        else
        {
            //error message and redirect
            $_SESSION['delete']="<div class='error'>Failed to delete food</div>";
            header('location:'.SITEURL.'admin/manage_food.php');
        }

        
    }
    else
    {
        //redirect to manage food page
        $_SESSION['unathorize']="<div class='error'>Unathorized access</div>";
        header('location:'.SITEURL.'admin/manage_food.php');
    }

?>