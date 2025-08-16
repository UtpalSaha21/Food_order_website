<?php include('../config/constants.php');?>
<html>
    <head>
        <title>Food Order Login</title>
        <link rel="stylesheet" href="../css/admin.css">
    </head>
    <body>
        <div class="login">
            <h1 class="text_center">Login</h1>
            <br><br>

            <?php
            if(isset($_SESSION['login']))
            {
                echo $_SESSION['login'];
                unset($_SESSION['login']);
            }
            if(isset($_SESSION['no_login_message']))
            {
                echo $_SESSION['no_login_message'];
                unset($_SESSION['no_login_message']);
            }
            ?>
            <br><br>

            <!--login starts here -->
            <form action=""method="POST" class="text_center">
                Username:<br>
                <input type="text" name="username" palceholder="Enter Username"><br><br>

                Password:<br>
                <input type="password" name="password" palceholder="Enter Password"><br><br>

                <input type="submit" name="submit" value="Login" class="button_primary"><br><br>
            </form>
            <!--login ends here -->

            <p class="text_center">created by - <a href="#">Utpal Saha</a></p>
        </div>
    </body>
</html>

<?php
//check whether the button is clicked or not
if(isset($_POST['submit']))
{
    //get the data from login (Form)
    echo $username = mysqli_real_escape_string($conn,$_POST['username']);
    echo $password = md5($_POST['password']);

    //sql query to check user with the username and password exists or not
    $sql = "SELECT * FROM admin WHERE user_name='$username' AND password='$password'";

    //execute the query
    $res = mysqli_query($conn,$sql);

    //count rows to check the user exists or not
    $count = mysqli_num_rows($res);

    if($count==1)
    {
        //user available and display login successful message
        $_SESSION['login']="<div class='success'>Login successful</div>";
        //to check whether the user is logged in or not and logout will unset the session
        $_SESSION['user']=$username;
        //redirect to home page
        header('location:'.SITEURL.'admin/index.php');
    }
    else
    {
        //user not available and login failed
        $_SESSION['login']="<div class='error text_center'>Username or password didn't match.</div>";
        //redirect to home page
        header('location:'.SITEURL.'admin/login.php');
    }
}
?>