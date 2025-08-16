<?php include('partials/menu.php');?>

<div class="main_content">
    <div class="wrapper">
        <h1>Update Category</h1>

        <br><br>

        <?php
            if(isset($_GET['id']))
            {
                //get the datails
                $id = $_GET['id'];

                //SQL query to get other details
                $sql = "SELECT * FROM category WHERE id=$id";

                //execute the query
                $res = mysqli_query($conn,$sql);

                //count the rows to check whther the id is valid or not
                $count = mysqli_num_rows($res);

                //check whether the query is exacuted or not
                if($count == 1)
                {
                    //id is valid get all the data
                    $row = mysqli_fetch_assoc($res);
                    $title = $row['title'];
                    $current_image = $row['image_name'];
                    $featured = $row['featured'];
                    $active = $row['active'];
                }
                else
                {
                    //redirect to manage category page with a session message
                    $_SESSION['no_category_found']="<div class='error'>Category not found</div>";
                    header('location:'.SITEURL.'admin/manage_category.php');
                }
            }
            else
            {
                //redirect to manage category page
                header('location:'.SITEURL.'admin/manage_category.php');
            }
        ?>

        <form action="" method="POST" enctype="multipart/form-data">

                <table class="tbl_30">
                    <tr>
                        <td>Title:</td>
                        <td>
                            <input type="text" name="title" value="<?php echo $title; ?>">
                        </td>
                    </tr>

                    <tr>
                        <td>Current Image:</td>
                        <td>
                            <?php
                                if($current_image !="")
                                {
                                    //display the image
                                    ?>

                                    <img src="<?php echo SITEURL;?>images/category/<?php echo $current_image;?>" width="150px">

                                    <?php
                                }
                                else
                                {
                                    //display error message
                                    echo "<div class='error'>Image not added</div>";
                                }
                            ?>
                        </td>
                    </tr>

                    <tr>
                        <td>New Image:</td>
                        <td>
                            <input type="file" name="image">
                        </td>
                    </tr>

                    <tr>
                        <td>Featured:</td>
                        <td>
                            <input <?php if($featured=="yes"){echo "checked";}?> type="radio" name="featured" value="yes"> Yes

                            <input <?php if($featured=="no"){echo "checked";}?> type="radio" name="featured" value="no"> No
                        </td>
                    </tr>

                    <tr>
                        <td>Active:</td>
                        <td>
                            <input <?php if($active=="yes"){echo "checked";}?> type="radio" name="active" value="yes"> Yes

                            <input <?php if($active=="no"){echo "checked";}?> type="radio" name="active" value="no"> No
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <input type="hidden" name="id" value="<?php echo $id;?>">
                            <input type="hidden" name="current_image" value="<?php echo $current_image;?>">
                            <input type="submit" name="submit" value="Update Category" class="button_secondary">
                        </td>
                    </tr>
                </table>
        </form>

        <?php
            if(isset($_POST['submit']))
            {
                //get all the values from [FORM]
                $id = $_POST['id'];
                $title = mysqli_real_escape_string($conn,$_POST['title']);
                $current_image = $_POST['current_image'];
                $featured = $_POST['featured'];
                $active = $_POST['active'];

                //updating the new image if selected
                //check whether the image is selected or not
                if(isset($_FILES['image']['name']))
                {
                    //get the image details
                    $image_name = $_FILES['image']['name'];

                    //check whether the image is available or not
                    if($image_name != "")
                    {
                        //image is available
                        //upload the image

                        //auto rename our image
                        //get the extension of our image(jpg, png, gif, etc) e.g. "food1.jpg"
                        $ext=end(explode('.',$image_name));

                        //rename the image
                        $image_name = "Food_Category_".rand(000,999).'.'.$ext;

                        $source_path = $_FILES['image']['tmp_name'];

                        $destination_path = "../images/category/".$image_name;

                        //finally upload the image
                        $upload = move_uploaded_file($source_path,$destination_path);

                        //check whether the image is uploaded or not
                        //if the image was not uploaded then we will stop the process and redirect with a error message
                        if($upload==false)
                        {
                            //set message
                            $_SESSION['upload']="<div class='error'>Failed to upload image</div>";
                            //redirect to add category page
                            header('location:'.SITEURL.'admin/manage_category.php');
                            //stop the process
                            die();
                        }

                        //remove the current image if current image is available
                        if($current_image !="")
                        {
                            $remove_path = "../images/category/".$current_image;

                            $remove = unlink($remove_path);

                            //check whether the image is removed or not
                            //if not removed then display failed message and stop the process
                            if($remove==false)
                            {
                                //failed to remove
                                $_SESSION['failed_to_remove'] = "<div class='error'>Failed to remove image</div>";
                                header('location:'.SITEURL.'admin/manage_category.php');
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

                //updates the database
                $sql2 = "UPDATE category SET
                        title = '$title',
                        image_name = '$image_name',
                        featured = '$featured',
                        active = '$active'
                        WHERE id=$id
                        ";
                
                //execute the query
                $res2 = mysqli_query($conn,$sql2);

                //redirect to manage category with message
                //check whether executed or not
                if($res2==true)
                {
                    //category updated
                    $_SESSION['update'] = "<div class='success'>Category updated successfully</div>";
                    header('location:'.SITEURL.'admin/manage_category.php');
                }
                else
                {
                    //failed to update
                    $_SESSION['update'] = "<div class='error'>Failed to update category</div>";
                    header('location:'.SITEURL.'admin/manage_category.php');
                }
            }
        ?>
    </div>
</div>

<?php include('partials/footer.php');?>