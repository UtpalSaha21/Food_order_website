<?php include('partials/menu.php') ?>

<div class="main_content">
            <div class="wrapper">
                <h1>Manage Food</h1>
                <br/><br/>
                

                <!-- Button -->
                 <a href="<?php echo SITEURL ;?>admin/add_food.php"class="button_primary">Add Food</a>

                 <br/><br/><br/>

                 <?php
                if(isset($_SESSION['add']))
                {
                    echo $_SESSION['add'];
                    unset($_SESSION['add']);
                }

                if(isset($_SESSION['delete']))
                {
                    echo $_SESSION['delete'];
                    unset($_SESSION['delete']);
                }

                if(isset($_SESSION['upload']))
                {
                    echo $_SESSION['upload'];
                    unset($_SESSION['upload']);
                }

                if(isset($_SESSION['unathorize']))
                {
                    echo $_SESSION['unathorize'];
                    unset($_SESSION['unathorize']);
                }
                
                if(isset($_SESSION['update']))
                {
                    echo $_SESSION['update'];
                    unset($_SESSION['update']);
                }

                if(isset($_SESSION['remove_failed']))
                {
                    echo $_SESSION['remove_failed'];
                    unset($_SESSION['remove_failed']);
                }
                
                ?>

                <table class="tbl_full">
                    <tr>
                        <th>S.N.</th>
                        <th>Title</th>
                        <th>Price</th>
                        <th>Image</th>
                        <th>Feature</th>
                        <th>Active</th>
                        <th>Actions</th>
                    </tr>

                    <?php
                        //create sql query toget the data from database
                        $sql = "SELECT * FROM food";

                        //execute the query
                        $res = mysqli_query($conn,$sql);

                        //check whether there's any food or not in the database
                        $count = mysqli_num_rows($res);

                        //serial number variable
                        $sn = 1;

                        if($count>0)
                        {
                            //food avaiable in database
                            //get the food from database and display
                            while($row=mysqli_fetch_assoc($res))
                            {
                                //get the values from individual coloums
                                $id = $row['id'];
                                $title = $row['title'];
                                $price = $row['price'];
                                $image_name = $row['image_name'];
                                $featured = $row['featured'];
                                $active = $row['active'];
                                ?>

                                <tr>
                                    <td><?php echo $sn++;?></td>
                                    <td><?php echo $title;?></td>
                                    <td>$<?php echo $price;?></td>
                                    <td>
                                        <?php
                                            //check whether we have image or not
                                            if($image_name=="")
                                            {
                                                //we don't have image and diplay error message
                                                echo "<div class='error'>Image not added.</div>";
                                            }
                                            else
                                            {
                                                //we have image.display the image
                                                ?>
                                                <img src="<?php echo SITEURL;?>images/food/<?php echo $image_name;?>" width="100px" >
                                                <?php
                                            }
                                        ?>
                                    </td>
                                    <td><?php echo $featured;?></td>
                                    <td><?php echo $active;?></td>
                                    <td>
                                        <a href="<?php echo SITEURL?>admin/update_food.php?id=<?php echo $id;?>"class="button_secondary">Update Food</a>
                                        <a href="<?php echo SITEURL?>admin/delete_food.php?id=<?php echo $id;?>&image_name=<?php echo $image_name;?>"class="button_third">Delete Food</a>
                                    </td>
                                </tr>

                                <?php

                            }
                        }
                        else
                        {
                            //food not added in the database
                            ?>
                            <tr>
                                <td colspan="7" ><div class="error">Food not added yet.</div></td>
                            </tr>
                            <?php
                        }
                    ?>

                    
                    
                </table>
            </div>
        </div>

<?php include('partials/footer.php') ?>