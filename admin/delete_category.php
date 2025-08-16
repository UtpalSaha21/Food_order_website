<?php

    include('../config/constants.php');
    //check whether the id and image_name value is set or not
    if(isset($_GET['id']) AND isset($_GET['image_name']))
    {
        //get the value and delete
        //echo "get value and delete";
        $id = $_GET['id'];
        $image_name = $_GET['image_name'];

        //remove the physical image file if available
        if($image_name != "")
        {
            //image is available so remove the image
            $path = "../images/category/".$image_name;

            //remove the image
            $remove = unlink($path);

            //if failed to remove image then show a error message and end the process
            if($remove==false)
            {
                //set the session message
                $_SESSION['remove'] = "<div class='error'>Failed to remove category image</div>";

                //redirect to manage category page
                header('location:'.SITEURL.'admin/manage_category.php');
                
                //stop the process
                die();
            }
        }

        //delete data from database
        //SQL query to delete data from database

        $sql = "DELETE FROM category WHERE id=$id";

        //execute the query
        $res = mysqli_query($conn,$sql);

        //check whether the data is deleted from database or not
        if($res==true)
        {
            //data is deleted and show a success message
            $_SESSION['delete'] = "<div class='success'>Category deleted successfully</div>";
            //redirect
            header('location:'.SITEURL.'admin/manage_category.php');
        }
        else
        {
            //failed to delete data and show a error message
            $_SESSION['delete'] = "<div class='error'>Failed to  delete category</div>";
            //redirect
            header('location:'.SITEURL.'admin/manage_category.php');
        }

        //redirect to manage category page with message
        
    }
    else
    {
        //redirect to manage category page
        header('location:'.SITEURL.'admin/manage_category.php');
    }
?>