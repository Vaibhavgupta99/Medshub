<?php
session_start();

// Create Database
$conn = mysqli_connect('localhost', 'root', '');
$sql = 'CREATE DATABASE IF NOT EXISTS medicine_db';
mysqli_query($conn, $sql);

// Create Table medicine_tb
$conn = mysqli_connect('localhost', 'root', '', 'medicine_db');
$sql = 'CREATE TABLE IF NOT EXISTS `medicine_db`.`medicine_tb` ( `id` INT(11) NOT NULL AUTO_INCREMENT , `name` VARCHAR(50) NOT NULL , `company_name` VARCHAR(50) , `expiry_date` VARCHAR(50) , `drawer_no` VARCHAR(5) , `image` VARCHAR(255) ,  PRIMARY KEY (`id`))';
mysqli_query($conn, $sql);

// Create Users Table
$sql = 'CREATE TABLE IF NOT EXISTS `users_tb` (`id` INT(4) NOT NULL  AUTO_INCREMENT, `name` VARCHAR(50) NOT NULL , `pass` VARCHAR(255) NOT NULL , PRIMARY KEY (`id`))';
mysqli_query($conn,$sql);

//include header page
include_once './header.php'; 

if(isset($_SESSION['admin'])) {
    if(isset($_GET['post'])){
        include_once './post.php';
    }
    else{
        include_once './home.php';
    }
}
else {
    include_once './login.php';
    /* include_once './post.php'; */
}

// include footer page
include_once './footer.php'; 

?>