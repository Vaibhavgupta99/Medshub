<?php 
session_start();

$conn = mysqli_connect('localhost', 'root', '', 'medicine_db');

$admin_name =  "MedsHub";
$admin_pass = md5("mystore");

if(isset($_POST['register'])){
    if($_SESSION['admin']){

        $name = $_POST['name'];
        $pass = md5($_POST['pass']);

        $sql = "INSERT INTO `users_tb`(`name`, `pass`) VALUES ('".$name."', '".$pass."')";
        mysqli_query($conn,$sql);

        header('location:index.php');
    }
}

elseif(isset($_POST['login'])){
    $name = $_POST['name'];
    $pass = md5($_POST['pass']);

    $sql = "SELECT * FROM `users_tb` WHERE `name` = '".$name."' AND `pass` = '".$pass."' ";
    $result = mysqli_query($conn,$sql);
    $row = mysqli_num_rows($result);
    $data = mysqli_fetch_assoc($result);

    if($row){
        $_SESSION['admin'] = "MyMeds";
       echo $_SESSION['admin_id'] = $data['id'];

    }
    elseif($name == $admin_name && $pass == $admin_pass){
        $_SESSION['admin'] = "MyMeds";
    }

    header('location:index.php');

}

elseif(isset($_POST['post'])){

    $name = $_POST['name'];
    $company = $_POST['company'];
    $exp_date = $_POST['exp_date'];
    $drawer = $_POST['drawer'];
    $img = "afdfd";

    $sql = "INSERT INTO `medicine_tb`(`name`, `company_name`, `expiry_date`, `drawer_no`, `image`) VALUES ('".$name."', '".$company."', '".$exp_date."', '".$drawer."', '".$img."')";
    mysqli_query($conn, $sql);

    header('location:index.php');
}

elseif(isset($_POST['update'])){

    $name = $_POST['name'];
    $company = $_POST['company'];
    $exp_date = $_POST['exp_date'];
    $drawer = $_POST['drawer'];
    $img = "afdfd";

    $sql = "UPDATE `medicine_tb` SET `name`='".$name."', `company_name`='".$company."', `expiry_date`='".$exp_date."',`drawer_no`='".$drawer."',`image`= '".$img."' WHERE `id` = '".$_POST['id']."'";
    mysqli_query($conn,$sql);

    header('location:index.php');
}

elseif(isset($_GET['delete'])){
    $id = $_GET['delete'];

    $sql = "DELETE FROM `medicine_tb` WHERE `id` = '".$id."'";
    mysqli_query($conn,$sql);
    header('location:index.php');
}

elseif(isset($_GET['delete_user'])){

    /* echo $_SESSION['admin_id']; */

    if($_GET['delete_user'] != $_SESSION['admin_id']){
        $sql = "DELETE FROM `users_tb` WHERE `id` = '".$_GET['delete_user']."'";
        mysqli_query($conn,$sql);
    }
    else{
        $_SESSION['err'] = "User is currently logged in";
    }   
    

    header('location:index.php');
}

else{
    header('location:index.php');
}


?>