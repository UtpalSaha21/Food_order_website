<?php include('partials/menu.php') ;?>

<div class="main_content">
    <div class="wrapper">
        <h1>Add Admin</h1>

        <br/><br/>
        <?php
            if(isset($_SESSION['add']))
                {
                    echo $_SESSION['add'];  //displaying session message
                    unset($_SESSION['add']); //removing session message
                }
        
        
        
        ?>

        <form action="" method="POST">
            <table class="tbl_30">
                <tr>
                    <td>Full Name: </td>
                    <td>
                        <input type="text" name="full_name" placeholder="Enter Your Name">
                    </td>
                </tr>
                <tr>
                    <td>Username: </td>
                    <td>
                        <input type="text" name="username" placeholder="Enter Your Userame">
                    </td>
                </tr>
                <tr>
                    <td>Password: </td>
                    <td>
                        <input type="password" name="password" placeholder="Your Password">
                    </td>
                </tr>
                <tr>
                    <td colspan="2">
                        <input type="submit" name="submit" value="Add Admin" class="button_secondary">
                    </td>
                </tr>
            </table>
        </form>
    </div>

</div>

<?php include('partials/footer.php') ;?>

<?php 
//process the value from [FORM] and save it in the database
//check the button is working perfectly

if(isset($_POST['submit']))
{
    //button clicked
    //get the data from [FROM]
    $full_name = mysqli_real_escape_string($conn,$_POST['full_name']);
    $username = mysqli_real_escape_string($conn,$_POST['username']);
    $password = md5($_POST['password']); //pass encryption by md5
    
    //SQL wuery to save the data into database
    $sql="INSERT INTO admin SET
    full_name='$full_name',
    user_name='$username',
    password='$password'
    ";


    //Executing query and storing the data into database
    $res = mysqli_query($conn ,$sql) or die(mysqli_error());

    //check sql executed or not
    if($res==TRUE)
    {
        //echo "inserted";
        //create a session variable to display massage 
        $_SESSION['add'] = "<div class='success'>Admin added successfully</div>";
        //redirect page to manage admin
        header("location:".SITEURL.'admin/manage_admin.php');
    }
    else
    {
        //echo "NOT";
        //create a session variable to display massage 
        $_SESSION['add'] = "<div class='error'>Failed to Add Admin</div>";
        //redirect page to add admin
        header("location:".SITEURL.'admin/add_admin.php');
    }
}
?>