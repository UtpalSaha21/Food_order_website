<?php include('partials/menu.php');?>

    <div class="main_content">
        <div class="wrapper">
            <h1>Update Admin</h1>
            <br><br>

            <?php
            //get the id of the selected admin

            $id = $_GET['id'];

            //create sql query to get details
            $sql = "SELECT * FROM admin WHERE id=$id";

            //execute the query
            $res = mysqli_query($conn,$sql);

            //check whether the query is executed or not
            if($res==true)
            {
                //check whether the data is available or not
                $count = mysqli_num_rows($res);

                //check whether we have admin data or not
                if($count==1)
                {
                    //get the details
                    $row = mysqli_fetch_assoc($res);
                    $fullname = $row['full_name'];
                    $username = $row['user_name'];
                }
                else
                {
                    //redirect to manage admin page
                    header('location:'.SITEURL.'admin/manage_admin.php');
                }
            }
            ?>
            <form action=""method="POST">
                <table class="tbl_30">
                    <tr>
                        <td>Full Name: </td>
                        <td>
                            <input type="text" name="full_name" value="<?php echo $fullname;?>">
                        </td>
                    </tr>

                    <tr>
                        <td>Username: </td>
                        <td>
                            <input type="text" name="username" value="<?php echo $username;?>">
                        </td>
                    </tr>

                    <tr>
                        <td colspan="2">
                            <input type="hidden" name="id" value="<?php echo $id;?>">
                            <input type="submit" name="submit" value="Update Admin" class="button_secondary">
                        </td>
                    </tr>
                </table>
            </form>
        </div>
    </div>

    <?php
    if(isset($_POST['submit']))
    {
        //echo "button clicked";
        //get all the values from (form)
        $id = $_POST['id'];
        $full_name = mysqli_real_escape_string($conn,$_POST['full_name']);
        $username = mysqli_real_escape_string($conn,$_POST['username']);

        //create a sql query to update admin
        $sql = "UPDATE admin SET
        full_name='$full_name',
        user_name='$username' 
        WHERE id='$id'
        ";
        //execute the query
        $res = mysqli_query($conn,$sql);

        //check whether the query executed successfully or not
        if($res==true)
        {
            //query executed and admin updated
            $_SESSION['update']="<div class='success'>Admin updated succesfully.</div>";
            //redirect to manage admin page
            header('location:'.SITEURL.'admin/manage_admin.php');
        }
        else
        {
            //admin update failed
            $_SESSION['update']="<div class='error'>Failed to update admin</div>";
            //redirect to manage admin page
            header('location'.SITEURL.'admin/manage_admin.php');
        }
    }
    
    ?>

<?php include('partials/footer.php');?>