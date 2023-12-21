<?php

    $conn = mysqli_connect('localhost', 'root', '', 'medicine_db');

?>

<style>
    body{
        background:#f3f7fb;
        background:url('./assets/images/bg1.jpg');
        background-size:cover;
        background-repeat:no-repeat;
        height:100vh;
        
    }
    .my_nav{
    background:#32aeb1;
    padding:15px 10px 10px 10px;
    box-shadow: 0 6px 12px -4px rgba(11,18,25,.1);
    position:fixed;
    }

    .shop_name{
        color:#fff;
    }
    .med_info{
        background:#0098da;
        background:#fff;
        border-radius:10px;
        padding:10px 10px 0px 20px;
        box-shadow: 0 6px 12px -4px rgba(11,18,25,.1);
        margin-bottom:20px;
    }
    .txt_center{
        text-align:center;
    }
    .expiry{
        background:red;
        padding:5px 0px;
        border-radius:7px;
        font-size:18px;
        font-weight:bold;
        margin-bottom:10px;
        color:whitesmoke;
    }
    .drawer{
        background:#32aeb1;
        padding:5px 0px;
        border-radius:7px;
        font-size:18px;
        font-weight:bold;
        margin-bottom:10px;
        color:whitesmoke;
    }
    .txt_bold{
        font-weight:bold;
    }
    .med_name{
        font-weight:bold;
        margin-bottom:2px;
    }
    .company_name{
        color:gray;
        margin-bottom:5px;
    }
    .edit{
        color:blue;
        margin-left:5px;
    }
    .delete{
        color:red;
        margin-left:5px;
    }
    .search_bar{
        border:2px solid black;
        background:whitesmoke;
        border-radius:50px;
    }
    .search_input{
        width:90%;
        border:none;
        border-radius:50px;
        padding:5px;
        padding-left:10px;
    }
    .search_input:focus-visible{
        border:none;
        outline:none;
    }
    #search_icon{
        margin-left:10px;
    }
    .add{
        margin-right:10px;
    }
    a{
        text-decoration:none;
    }
    .add_user{
        text-align:right;
        padding:10px 20px;
        margin-top:75px;
    }
    .modal-header{
        border-bottom:none;
        background:#32aeb1;
        color:#fff;
    }
    .btn-close{
        color:#fff;
    }
    .user_form{
        padding: 0px 10px 10px 10px;
        text-align:left;
    }
    .cc{
        width:100%;
        text-align:center;
    }
    .register{
        background:#32aeb1;
        border:none;
    }
    .m_top{
        margin-top:5px;
    }
    .del{
        text-align:left;
        margin-top:10px;
        border-bottom: 1px solid gray;
        padding:5px 10px;
    }
    .btn_clr_blue{
        background:blue;
    }

    @media (max-width:992px) {
        .add_user {
            margin-top:145px;
        }
    }
    
</style>


<?php
    if(isset($_SESSION['err'])){
        echo '<script>
        alert("'.$_SESSION['err'].'")
    </script>';
        unset($_SESSION['err']);
    }
?>


<div class="container-fluid my_nav">
    <div class="row">
        <div class="col-lg-4 c1">
            <a href="index.php"><h2 class="shop_name">MedsHub</h2></a>
        </div>
        <div class="col-lg-4">
            <form action="index.php" method="post">
                <div class="search_bar">                        
                    <input class="search_input" type="search" placeholder="Search Medicine" name="search" value="<?php echo (isset($_POST['search_medicine']))? $_POST['search'] : ''; ?>">
                    <input id="search_btn" hidden type="submit" name="search_medicine">
                    <i onclick="search()" id="search_icon" class="fa fa-search"></i>
                </div>
            </form> 
        </div>
        <div class="col-lg-4 d-flex justify-content-end">
            <a class="add m_top" href="index.php?post"><div class="btn btn-primary btn_clr_blue">Add Medicine</div></a>
            <a class="m_top" href="logout.php"><div class="btn btn-danger">Logout</div></a>
        </div>
    </div>
</div>


<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12 add_user ">
            <!-- Button trigger modal -->
            <button type="button" class="btn btn-primary txt_bold " data-bs-toggle="modal" data-bs-target="#exampleModal">Add User</button>
            <button type="button" class="btn btn-danger txt_bold" data-bs-toggle="modal" data-bs-target="#exampleModal_user_details"><i class="fa fa-trash"></i> Delete User</button>

<!-- Modal Start -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Add User</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="conn.php" method="post" class="user_form">
                <label class="mt-2 txt_bold">Name:</label>
                <input class="form-control mt-1 mb-3" type="text" name="name" placeholder="Enter name">
                <label class="txt_bold">Password:</label>
                <input class="form-control mt-1 mb-3" type="password" name="pass" placeholder="Enter password">   
                <div class="cc">
                    <input class="btn btn-primary register" type="submit" value="Register" name="register">
                </div>
      </form>
    </div>
  </div>
</div>
<!-- Model End -->

<!-- Modal User delete Start -->
<div class="modal fade" id="exampleModal_user_details" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Delete User</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <?php
        $sql = "SELECT `id`, `name`, `pass` FROM `users_tb` WHERE 1";
        $result = mysqli_query($conn,$sql);
        
        while($row = mysqli_fetch_assoc($result)){
            echo '<div class="container del">
            <div class="row">
                <div class="col-lg-9">
                    <h4 class="del_name">'.$row['name'].'</h4>
                </div>
                <div class="col-lg-3 justify-content-center align-items-center">
                    <a href="conn.php? delete_user='.$row['id'].'"><div class="btn btn-danger">Delete</div></a>
                </div>
            </div>
          </div>';
        }
      ?>
    </div>
  </div>
</div>

<!-- Model End -->

        </div>
            <?php 

                if(isset($_POST['search_medicine'])){
                    $search = $_POST['search'];

                    $sql = "SELECT * FROM `medicine_tb` WHERE `name` like '%".$search."%'";
                }
                else{
                    $sql = "SELECT * FROM `medicine_tb` WHERE 1";
                }

                
                $result= mysqli_query($conn,$sql);

                while( $row = mysqli_fetch_assoc($result)){
                    echo'<div class="col-lg-6">
                    <div class="med_info">
                    <div class="row">
                        <div class="col-6">
                            <h4 class="med_name">'.$row['name'].'</h4>
                            <p class="company_name">'.$row['company_name'].'</p>
                            <a href="index.php?edit='.$row['id'].' & post"><i class="fa fa-edit edit"></i></a> 
                            <a href="conn.php?delete='.$row['id'].'"><i class="fa fa-trash delete"></i></a> 
                        </div>
                        <div class="col-3 txt_center">
                            <p class="expiry">Expiry Date</p>
                            <p class="txt_bold">'.$row['expiry_date'].'</p>
                        </div>
                        <div class="col-3 txt_center">
                            <p class="drawer">Drawer Number</p>
                            <p class="txt_bold">'.$row['drawer_no'].'</p>
                        </div>
                    </div>
                </div> 
                </div>  ';
                }
                                    
            ?>
    </div>
</div>

     
<script>
    function search(){
        document.getElementById('search_btn').click();
    }

document.getElementById('search_btn').addEventListener("keypress", function() {
  if (event.key === "Enter") {
    document.getElementById("search_btn").click();
  }
});
</script>