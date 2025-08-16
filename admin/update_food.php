<?php ob_start(); ?>
<?php include('partials/menu.php'); ?>

<?php
    if(isset($_GET['id']))
    {
        //get all the details
        $id = $_GET['id'];
        //sql query
        $sql2 = "SELECT * FROM food WHERE id=$id";

        //execute the query
        $res2 = mysqli_query($conn,$sql2);
        
        //get all value based on query executed
        $row2 = mysqli_fetch_assoc($res2);

        //get the individual values of selected food
        $title = $row2['title'];
        $description = $row2['description'];
        $price = $row2['price'];
        $current_image = $row2['image_name'];
        $current_category = $row2['category_id'];
        $featured = $row2['featured'];
        $active = $row2['active'];
    }
    else
    {
        //redirect to manage food page
        header('location:'.SITEURL.'admin/manage_food.php');
    }
?>

<div class="main_content">
    <div class="wrapper">
        <h1>Update Food</h1>
        <br><br>

        <form action="" method="POST" enctype="multipart/form-data">
            <table class="tbl_30">

                <tr>
                <td>Title: </td>
                <td>
                    <input type="text" name="title" value="<?php echo $title;?>">
                </td>
                </tr>

                <tr>
                    <td>Description: </td>
                    <td>
                        <textarea name="description" cols="30" rows="5" ><?php echo $description;?></textarea>
                    </td>
                </tr>

                <tr>
                    <td>Price: </td>
                    <td>
                        <input type="number" name="price" value="<?php echo $price;?>">
                    </td>
                </tr>

                <tr>
                    <td>Current image: </td>
                    <td>
                        <?php
                            if($current_image=="")
                            {
                                //image not available
                                echo "<div class='error'>Image not vailable</div>";
                            }
                            else
                            {
                                //image available
                                ?>
                                    <img src="<?php echo SITEURL;?>images/food/<?php echo $current_image; ?> " width="150px">
                                <?php
                            }
                        ?>
                    </td>
                </tr>

                <tr>
                    <td>Select new image: </td>
                    <td>
                        <input type="file" name="image">
                    </td>
                </tr>

                <tr>
                    <td>Category: </td>
                    <td>
                        <select name="category">
                            <?php
                                //query to get active categories
                                $sql = "SELECT * FROM category WHERE active='yes'";

                                //execute the query
                                $res = mysqli_query($conn,$sql);

                                //check whether there is any category or not
                                $count = mysqli_num_rows($res);
                                if($count>0)
                                {
                                    //category avaiable
                                    while($row=mysqli_fetch_assoc($res))
                                    {
                                        $category_title = $row['title'];
                                        $category_id = $row['id'];

                                        ?>

                                        <option <?php if($current_category==$category_id){echo "selected";} ?> value="<?php echo $category_id;?>"><?php echo $category_title;?></option>
                                        
                                        <?php
                                    }
                                }
                                else
                                {
                                    //category not available
                                    echo "<option value='0'>Category not available</option>";
                                }
                            
                            ?>
                            
                        </select>
                    </td>
                </tr>

                <tr>
                <td>Featured: </td>
                <td>
                    <input <?php if($featured=="yes"){echo "checked";} ?> type="radio" name="featured" value="yes"> Yes
                    <input <?php if($featured=="no"){echo "checked";} ?> type="radio" name="featured" value="no"> No
                </td>
                </tr>

                <tr>
                    <td>Active: </td>
                    <td>
                        <input <?php if($active=="yes"){echo "checked";} ?> type="radio" name="active" value="yes"> Yes
                        <input <?php if($active=="no"){echo "checked";} ?> type="radio" name="active" value="no"> No
                    </td>
                </tr>

                <tr>
                    <td>
                        <input type="hidden" name="id" value="<?php echo $id; ?>">
                        <input type="hidden" name="current_image" value="<?php echo $current_image; ?>">

                        <input type="submit" name="submit" value="Update Food" class="button_secondary">
                    </td>
                </tr>

            </table>
        </form>

        <?php

            if(isset($_POST['submit']))
            {
                //1.get all the details from FORM
                $id = $_POST['id'];
                $title = mysqli_real_escape_string($conn,$_POST['title']);
                $description = mysqli_real_escape_string($conn,$_POST['description']);
                $price = mysqli_real_escape_string($conn,$_POST['price']);
                $current_image = $_POST['current_image'];
                $category = $_POST['category'];

                $featured = $_POST['featured'];
                $active = $_POST['active'];

                //2.upload the image if selected
                //check whether the upload button clicked or not
                if(isset($_FILES['image']['name']))
                {
                    $image_name = $_FILES['image']['name'];
                    //check whether the file ia available or not
                    if($image_name!="")
                    {
                        //rename the image
                        //$p = explode('.',$image_name);
                        $ext = end(explode('.',$image_name));
                        $image_name = "Food_Name_".rand(0000,9999).'.'.$ext;
                        $src_path = $_FILES['image']['tmp_name'];  //source path
                        $dst_path = "../images/food/".$image_name; //destination path

                        //upload
                        $upload = move_uploaded_file($src_path,$dst_path);

                        //check whether the image is uploaded or not
                        if($upload==false)
                        {
                            //failed to upload
                            $_SESSION['upload'] = "<div class='error'>Failed to upload image</div>";
                            header('location:'.SITEURL.'admin/manage_food.php');
                            die();
                        }
                        
                        //3.remove the image if new is uploaded and image exists
                        //remove current image if available
                        if($current_image!="")
                        {
                            $remove_path = "../images/food/".$current_image;

                            $remove = unlink($remove_path);
                            if($remove==false)
                            {
                                $_SESSION['remove_failed']="<div class='error'>Failed to remove image</div>";
                                header('location:'.SITEURL.'admin/manage_food.php');
                                die();
                            }
                        }
                    }
                    else
                    {
                        $image_name = $current_image;
                    }
                }
                else
                {
                    $image_name = $current_image;
                }

                

                //4.update the food in database
                $sql3 = "UPDATE food SET
                title = '$title',
                description = '$description',
                price = $price,
                image_name = '$image_name',
                category_id = '$category',
                featured = '$featured',
                active = '$active'
                WHERE id=$id
                ";

                //execute query
                $res3 = mysqli_query($conn,$sql3);

                //check query executed or not
                if($res3==true)
                {
                    //success and redirect to manage food page
                    $_SESSION['update'] = "<div class='success'>Food updated successfully</div>";
                    header('location:'.SITEURL.'admin/manage_food.php');
                }
                else
                {
                    //failed and redirect to manage food page
                    $_SESSION['update'] = "<div class='error'>Failed to update food</div>";
                    header('location:'.SITEURL.'admin/manage_food.php');
                }

                
            }
        ?>

    </div>
</div>

<?php include('partials/footer.php');?>