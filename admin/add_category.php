<?php include('partials/menu.php');?>
<div class="main_content">
    <div class="wrapper">
        <h1>Add Category</h1>
        <br><br>
        <?php
        if(isset($_SESSION['add']))
        {
            echo $_SESSION['add'];
            unset($_SESSION['add']);
        }

        if(isset($_SESSION['upload']))
        {
            echo $_SESSION['upload'];
            unset($_SESSION['upload']);
        }
        ?>
        <br><br>

        <!--Add category Form starts-->
        <form action="" method="POST" enctype="multipart/form-data">
            <table class="tble_30">
                <tr>
                    <td>Title: </td>
                    <td>
                        <input type="text" name="title" placeholder="Category Title">
                    </td>
                </tr>

                <tr>
                    <td>Select Image: </td>
                    <td>
                        <input type="file" name="image">
                    </td>
                </tr>

                <tr>
                    <td>Featured: </td>
                    <td>
                        <input type="radio" name="featured" value="yes"> yes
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
                        <input type="submit" name="submit" value="Add Category" class="button_secondary">
                    </td>
                </tr>
            </table>
        </form>
        <!--Add category Form ends-->
        <?php
        if(isset($_POST['submit']))
        {
            //get the data from category Form
            $title = mysqli_real_escape_string($conn,$_POST['title']);
            //For radio input.we need to check whether the button is selected or not
            if(isset($_POST['featured']))
            {
                //get the value 
                $featured = $_POST['featured'];
            }
            else
            {
                //set the default value
                $featured = "no";
            }

            if(isset($_POST['active']))
            {
                //get the value 
                $active = $_POST['active'];
            }
            else
            {
                //set the default value
                $active = "no";
            }

            //check whether the image is selected or not and set the value for image name accordingly
            if(isset($_FILES['image']['name']))
            {
                //upload the image
                //To upload image we need image name,its source path and destination path
                $image_name = $_FILES['image']['name'];

                //upload the image inly if image is selected
                if($image_name !="")
                {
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
                        header('location:'.SITEURL.'admin/add_category.php');
                        //stop the process
                        die();
                    }
                }
            }
            else
            {
                //Don't upload the image and set image_name value as blank
                $image_name = "";
            }
            
            //create a sql query to insert category data into database
            $sql = "INSERT INTO category SET
            title='$title',
            image_name='$image_name',
            featured='$featured',
            active='$active'
            ";

            //execute the query
            $res = mysqli_query($conn,$sql);

            //check whether the query executed or not and data added or not
            if($res==true)
            {
                //query executed and category added
                $_SESSION['add']="<div class='success'>Category added successfully.</div>";
                //redirect
                header('location:'.SITEURL.'admin/manage_category.php');
            }
            else
            {
                //failed to add category
                $_SESSION['add']="<div class='error'>Failed to add category..</div>";
                //redirect
                header('location:'.SITEURL.'admin/add_category.php');
            }
        }
        ?>
    </div>
</div>
<?php include('partials/footer.php');?>