<?php include('partials/menu.php') ; ?>

<div class="main_content">
    <div class="wrapper">
        <h1>Add Food</h1>

        <br><br>
        <?php
        if(isset($_SESSION['upload']))
        {
            echo $_SESSION['upload'];
            unset($_SESSION['upload']);
        }
        ?>

        <form action="" method="POST" enctype="multipart/form-data">
            <table class="tbl_30">

            <tr>
                <td>Title: </td>
                <td>
                    <input type="text" name="title" placeholder="Title of the food">
                </td>
            </tr>

            <tr>
                <td>Description: </td>
                <td>
                    <textarea name="description" cols="30" rows="5" placeholder="Description of the food"></textarea>
                </td>
            </tr>

            <tr>
                <td>Price: </td>
                <td>
                    <input type="number" name="price" >
                </td>
            </tr>

            <tr>
                <td>Select image: </td>
                <td>
                    <input type="file" name="image" >
                </td>
            </tr>

            <tr>
                <td>Category: </td>
                <td>
                    <select name="category" >

                        <?php
                            //create sql query to display categories from database
                            //1.write a sql query to get all active categories
                            $sql = "SELECT * FROM category WHERE active='yes'";

                            //execute the quer
                            $res = mysqli_query($conn,$sql);

                            //count rows to check whether we have categories or not
                            $count = mysqli_num_rows($res);

                            //If count is greater than zero then we have category
                            if($count>0)
                            {
                                //we have category
                                while($row=mysqli_fetch_assoc($res))
                                {
                                    //get details from database
                                    $id = $row['id'];
                                    $title = $row['title'];
                                    ?>
                                    <option value="<?php echo $id;?>"><?php echo $title;?></option>
                                    <?php
                                }
                            }
                            else
                            {
                                //we don't have category
                                ?>
                                <option value="0">No Category Found</option>
                                <?php
                            }


                            //2.Display 
                        ?>

                    </select>
                </td>
            </tr>

            <tr>
                <td>Featured: </td>
                <td>
                    <input type="radio" name="featured" value="yes"> Yes
                    <input type="radio" name="featured" value="no"> No
                </td>
            </tr>

            <tr>
                <td>Active: </td>
                <td>
                    <input type="radio" name="active" value="yes"> Yes
                    <input type="radio" name="active" value="no"> No
                </td>
            </tr>

            <tr>
                <td colspan="2">
                    <input type="submit" name="submit" value="Add Food" class="button_secondary">
                </td>
            </tr>

            </table>
        </form>

        <?php
            //check whether the button is clicked or not
            if(isset($_POST['submit']))
            {
                //add the food in database
                //1.get the data from Form
                $title = mysqli_real_escape_string($conn,$_POST['title']);
                $description = mysqli_real_escape_string($conn,$_POST['description']);
                $price = mysqli_real_escape_string($conn,$_POST['price']);
                $category = $_POST['category'];

                //check whether radio button is checked or not
                if(isset($_POST['featured']))
                {
                    $featured = $_POST['featured'];
                }
                else
                {
                    $featured = "no"; //setting the default value
                }

                if(isset($_POST['active']))
                {
                    $active = $_POST['active'];
                }
                else
                {
                    $active = "no"; //setting the default value
                }

                //2.upload the image if selected
                //check whether the select image is clicked or not.upload image only if the image is selected
                if(isset($_FILES['image']['name']))
                {
                    //get the details of the selected image
                    $image_name = $_FILES['image']['name'];

                    //check whether the image is selected or not.upload image only if the image is selected
                    if($image_name!="")
                    {
                        //image is selected
                        //1.rename the image
                        //get the extension of selected image
                        $ext = end(explode('.',$image_name));

                        //create a new name for image
                        $image_name = "Food_Name_".rand(0000,9999).'.'.$ext;

                        //2.upload the image
                        //source path of the image
                        $src = $_FILES['image']['tmp_name'];

                        //destination path
                        $dst ="../images/food/".$image_name;

                        //finally upload the selected image
                        $upload = move_uploaded_file($src,$dst);

                        //check whether the image is uploaded or not
                        if($upload==false)
                        {
                            //failed to upload the image
                            //redirect to add food page
                            $_SESSION['upload'] = "<div class='error'>Failed to upload image</div>";
                            header('location:'.SITEURL.'admin/add_food.php');
                            //stop the process
                            die();
                        }

                    }
                }
                else
                {
                    $image_name = ""; //setting default value as blank
                }

                //3.insert the data in database
                //create a sql query
                $sql2 = "INSERT INTO food SET
                title = '$title',
                description = '$description',
                price = $price,
                image_name = '$image_name',
                category_id = '$category',
                featured = '$featured',
                active = '$active'
                ";

                //execute the query
                $res2 = mysqli_query($conn,$sql2);

                //4.redirect with a message to manage food page
                //check whether data inserted successfully or not
                if($res2 == true)
                {
                    //data inserted successfully
                    $_SESSION['add'] = "<div class='success'>Food added successfully</div>";
                    header('location:'.SITEURL.'admin/manage_food.php');
                }
                else
                {
                    //failed to insert data
                    $_SESSION['add'] = "<div class='error'>Failed to add food</div>";
                    header('location:'.SITEURL.'admin/manage_food.php');
                }

                
            }
        ?>
    </div>
</div>

<?php include('partials/footer.php') ; ?>