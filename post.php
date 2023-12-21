<?php

$conn = mysqli_connect('localhost', 'root', '', 'medicine_db'); 

?>


<style>
    body {
        background: #262833;
    }
    .exam_details {
        background: #262833;
        color: #fcfcfc;
        padding:20px;
        font-size: 18px;
        font-weight: 500;
    }

    .btn_center {
        text-align: center;
    }

    .btn {
        padding: 5px 50px;
        border: none;
    }

    .btn.b1 {
        background: green;
    }

    .head{
        font-size: 24px;
    }
    input{
        color:#000;
    }
</style>



<form action="conn.php" method="post" enctype="multipart/form-data">

<div class="container exam_details">
    <div class="row">
        <div class="col-lg-12 mb-3">
            <h2 class="head">Upload Medicine Details:</h2>
        </div>

       <!--  <div class="col-lg-6">

            <label class="mb-1">Medicine Image:</label>                        
            <input id="FileUpload" name="image" class="form-control" type="file" accept="image/*" >
          
        </div> -->

        <?php 
            if(isset($_GET['edit'])){
                $sql = "SELECT * FROM `medicine_tb` WHERE `id` = '".$_GET['edit']."'";
                $result= mysqli_query($conn,$sql);
                $row = mysqli_fetch_assoc($result);     
            }           
        ?>

            <div class="col-lg-6">
                <label class="mb-1">Medicine Name:</label>
                <input required id="name" class="form-control" type="text" name="name" value="<?php echo (isset($row['name']))? $row['name']: ''; ?>">
        
                <label class="mt-3 mb-1">Company Name:</label>
                <input required id="company" class="form-control" type="text" name="company" value="<?php echo (isset($row['company_name']))? $row['company_name']: ''; ?>">
    
                <label class="mt-3 mb-1">Expiry Date:</label>
                <input required id="exp_date" class="form-control" type="text" name="exp_date" value="<?php echo (isset($row['expiry_date']))? $row['expiry_date']: ''; ?>">
    
                <label class="mt-3 mb-1">Drawer Number:</label>
                <input required id="drawer" class="form-control" type="text" name="drawer" value="<?php echo (isset($row['drawer_no']))? $row['drawer_no']: ''; ?>">

                <input hidden class="form-control" type="text" name="id" value="<?php echo (isset($row['id']))? $row['id']: ''; ?>">
                
            </div>

            
            
            <div class="col-lg-12 btn_center mt-5">
            <?php 
                if(isset($_GET['edit'])){
                    echo "<input type='Submit' onclick='return confirm(\"Are You Sure... ?\")' class='btn btn-primary b1' name='upload' value='Upload'>";
                }
                else{
                    echo "<input type='Submit' onclick='return confirm(\"Are You Sure... ?\")' class='btn btn-primary b1' name='post' value='Upload'>";
                }
            ?>

                <input type="Reset" class="btn btn-primary b2" value="Reset"> 
            </div>

       
        
    </div>
</div>

</form>

