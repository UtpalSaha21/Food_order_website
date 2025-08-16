<?php include('partials/menu.php') ;?>
        <!--Main content section starts-->
        <div class="main_content">
            <div class="wrapper">
                <h1>Manage Admin</h1>
                <br/>


                <?php
                if(isset($_SESSION['add']))
                {
                    echo $_SESSION['add'];  //displaying session message
                    unset($_SESSION['add']); //removing session message
                }
                if(isset($_SESSION['delete']))
                {
                    echo $_SESSION['delete'];  //displaying session message
                    unset($_SESSION['delete']);//removing session message
                }
                if(isset($_SESSION['update']))
                {
                    echo $_SESSION['update'];  //displaying session message
                    unset($_SESSION['update']);//removing session message
                }
                if(isset($_SESSION['user_not_found']))
                {
                    echo $_SESSION['user_not_found'];
                    unset($_SESSION['user_not_found']);
                }
                if(isset($_SESSION['pass_not_match']))
                {
                    echo $_SESSION['pass_not_match'];
                    unset($_SESSION['pass_not_match']);
                }
                if(isset($_SESSION['change_password']))
                {
                    echo $_SESSION['change_password'];
                    unset($_SESSION['change_password']);
                }
                
                ?>
                <br><br><br>

                <!-- Button -->
                 <a href="add_admin.php"class="button_primary">Add Admin</a>

                 <br/><br/><br/>

                <table class="tbl_full">
                    <tr>
                        <th>S.N.</th>
                        <th>Full Name</th>
                        <th>Username</th>
                        <th>Actions</th>
                    </tr>

                    <?php
                        //get all admin
                        $sql = "SELECT * FROM admin";
                        //Execute the query
                        $res = mysqli_query($conn,$sql);
                        //check whether the query is executed or not
                        if($res == true)
                        {
                            //count rows
                            $count = mysqli_num_rows($res);
                            $sn = 1 ; //a variable
                            if($count>0)
                            {
                                //we have data in the databasae
                                while($rows=mysqli_fetch_assoc($res))
                                {
                                    $id = $rows['id'];
                                    $full_name = $rows['full_name'];
                                    $username = $rows['user_name'];

                                    //Display
                    ?>
                                        <tr>
                                            <td><?php echo $sn++;?>.</td>
                                            <td><?php echo $full_name;?></td>
                                            <td><?php echo $username;?></td>
                                            <td>
                                                <a href="<?php echo SITEURL;?>admin/change_password.php?id= <?php echo $id;?>"class="button_primary">Change Password</a>
                                                <a href="<?php echo SITEURL;?>admin/update_admin.php?id= <?php echo $id; ?>"class="button_secondary">Update Admin</a>
                                                <a href="<?php echo SITEURL;?>admin/delete_admin.php?id= <?php echo $id; ?>"class="button_third">Delete Admin</a>
                                            </td>
                                        </tr>
                            <?php            
                                }
                            }
                            else
                            {
                                //we don't have data in the database
                            }
                        }
                    ?>
                </table>
            </div>
        </div>
        <!--Main content section Ends-->
<?php include('partials/footer.php') ?>