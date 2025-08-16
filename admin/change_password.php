<?php include('partials/menu.php')?>

<div class="main_content">
    <div class="wrapper">
        <h1>Change Password</h1>
        <br><br>

        <?php
        if(isset($_GET['id']))
        {
            $id = $_GET['id'];
        }
        ?>

        <form action=""method="POST">
            <table class="tbl_30">
                <tr>
                    <td>Current Password:</td>
                    <td>
                        <input type="password" name="current_password" placeholder="Current Password">
                    </td>
                </tr>
                <tr>
                    <td>New Password:</td>
                    <td>
                        <input type="password" name="new_password" placeholder="New Password">
                    </td>
                </tr>
                <tr>
                    <td>Confirm Password:</td>
                    <td>
                        <input type="password" name="confirm_password" placeholder="Confirm Password">
                    </td>
                </tr>
                <tr>
                    <td colspan="2">
                        <input type="hidden" name="id" value="<?php echo $id;?>">
                        <input type="submit" name="submit" value="Change Password" class="button_secondary">
                    </td>
                </tr>
            </table>
        </form>
    </div>
</div>

<?php
if(isset($_POST['submit']))
{
    //get the data from (Form)
    $id = $_POST['id'];
    $current_password = md5($_POST['current_password']);
    $new_password = md5($_POST['new_password']);
    $confirm_password = md5($_POST['confirm_password']);

    //check whether the user with current id and password is exists or not
    $sql = "SELECT * FROM admin WHERE id=$id AND password='$current_password'";

    //execute the query
    $res = mysqli_query($conn,$sql);

    if($res==true)
    {
        //check whether the data is available or not
        $count = mysqli_num_rows($res);

        if($count==1)
        {
            //user exist and password canbe changed
            //echo "user found";
            //check whether the new password and confirm password match or not
            if($new_password==$confirm_password)
            {
                //update the password
                //sql query for update password
                $sql2 ="UPDATE admin SET
                password='$new_password' 
                WHERE id=$id";

                //execute the query
                $res2 = mysqli_query($conn,$sql2);

                //check whether the query is executed or not
                if($res2==true)
                {
                    //update the password and display success message
                    $_SESSION['change_password']="<div class='success'>password changed successfully.</div>";
                    //redirect
                    header('location:'.SITEURL.'admin/manage_admin.php');
                }
                else
                {
                    //display error message
                    $_SESSION['change_password']="<div class='error'>password changed failed.</div>";
                    //redirect
                    header('location:'.SITEURL.'admin/manage_admin.php');
                }
            }
            else
            {
                //redirect to manage admin page with the error message
                $_SESSION['pass_not_match']="<div class='error'>password do not match.</div>";
                //redirect
                header('location:'.SITEURL.'admin/manage_admin.php');
            }
        }
        else
        {
            //set user not exist message and redirect to manage admin page
            $_SESSION['user_not_found']="<div class='error'>User not found or wrong password.</div>";
            //redirect
            header('location:'.SITEURL.'admin/manage_admin.php');
        }
    }
    //check the new password and confirm password match or not
    //change password if above all are true
}
?>

<?php include('partials/footer.php')?>