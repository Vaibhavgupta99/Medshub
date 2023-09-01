<?php
session_start();

// //connect server and create database u577668149_movie_db
// $conn = mysqli_connect('localhost', 'root', '');
// $sql = 'CREATE DATABASE IF NOT EXISTS u577668149_movie_db';
// mysqli_query($conn, $sql);

// create table movie_usertb
$conn = mysqli_connect('localhost', 'root', '', 'u577668149_movie_db');
// $sql = 'CREATE TABLE `u577668149_movie_db`.`movie_usertb` ( `id` INT(11) NOT NULL AUTO_INCREMENT , `name` VARCHAR(25) NOT NULL , `email` VARCHAR(25) NOT NULL , `phone` VARCHAR(15) NOT NULL , `pass` VARCHAR(255) NOT NULL , `status` INT(1) NOT NULL , `date` VARCHAR(25) NOT NULL , `upload_count` INT(4) NOT NULL , PRIMARY KEY (`id`), UNIQUE (`email`))';
// mysqli_query($conn, $sql);

// // create table movie_details
// $sql = 'CREATE TABLE `u577668149_movie_db`.`movie_detailtb` ( `id` INT(11) NOT NULL AUTO_INCREMENT , `movie_name` VARCHAR(255) , `movie_language` VARCHAR(100) , `movie_year` INT(4) , `movie_rating` VARCHAR(4) , `movie_genre` VARCHAR(255) , `movie_cast` VARCHAR(255) , `movie_state` VARCHAR(15) , `upload_id` INT(4) , `upload_dateTime` VARCHAR(25), PRIMARY KEY (`id`) )';
// mysqli_query($conn, $sql);

// // create table movie_link
// $sql = 'CREATE TABLE `u577668149_movie_db`.`movie_linktb` ( `id` INT(11) NOT NULL AUTO_INCREMENT , `movie_link` VARCHAR(1500), PRIMARY KEY (`id`) )';
// mysqli_query($conn, $sql);

// // alter table movie_details
// $sql = 'ALTER TABLE `movie_detailtb` ADD `movie_poster` VARCHAR(255) AFTER `movie_name`;';
// mysqli_query($conn, $sql);

// // alter link table
// $sql = 'ALTER TABLE `movie_linktb` ADD `movielink480` VARCHAR(255) AFTER `movie_link`, ADD `movielink720` VARCHAR(255) AFTER `movielink480`, ADD `movielink1080` VARCHAR(255) AFTER `movielink720`;';
// mysqli_query($conn, $sql);

// //like table
// $sql = 'CREATE TABLE `u577668149_movie_db`.`movie_like` ( `user_id` INT(4) NOT NULL , `post_id` INT(11) NOT NULL , `like_status` INT(1) NOT NULL) ENGINE = MyISAM;';
// mysqli_query($conn, $sql);

// // last login date time
// $sql = 'ALTER TABLE `movie_usertb` ADD `last_login_date` VARCHAR(25) NOT NULL AFTER `upload_count`;';
// mysqli_query($conn, $sql);

// // last logout date time
// $sql = 'ALTER TABLE `movie_usertb` ADD `last_logout_date` VARCHAR(25) NOT NULL AFTER `last_login_date`;';
// mysqli_query($conn, $sql);


// insert multidata
// for ($i=1; $i <= 500; $i++) { 
//     $sql = 'INSERT INTO `movie_detailtb`(`id`, `movie_name`, `movie_poster`, `movie_language`, `movie_year`, `movie_rating`, `movie_genre`, `movie_cast`, `movie_state`, `upload_id`, `upload_dateTime`) VALUES ("'.$i.'","Disenchanted","Disenchanted7425.jpg","English, Hindi","2022","5.9","Action, Adventure","casting.....","Hollywood","1","22-Apr-2023 10:41:57am")';
//     mysqli_query($conn, $sql);

//     $sql = 'INSERT INTO `movie_linktb`(`id`, `movie_link`, `movielink480`,     `movielink720`, `movielink1080`) VALUES ("'.$i.'","https://www.google.com/","https://www.google.com/","https://www.google.com/","https://www.google.com/")';
//     mysqli_query($conn, $sql);
// }

// //Alter table for cover
// $sql='ALTER TABLE `movie_detailtb` ADD `movie_cover` VARCHAR(255) NULL DEFAULT NULL AFTER `movie_poster`;';
// mysqli_query($conn, $sql);

// Add Web-series ;
// $sql='ALTER TABLE `movie_detailtb` ADD `webseries` INT(15) NULL DEFAULT NULL AFTER `upload_dateTime`';
// mysqli_query($conn, $sql);

if (isset($_GET['post_id'])) {
    $sql = "SELECT * FROM `movie_detailtb` LEFT JOIN `movie_linktb` ON `movie_detailtb`.`id`=`movie_linktb`.`id` WHERE `movie_detailtb`.`id`='".$_GET['post_id']."'";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);

}
?>

<?php

include_once './header.php'; 

if (isset($_GET['url'])) {
        if ($_GET['url'] == 'pc_games') {
        $_SESSION['search_game'] = "search_game";
}
include_once './movie_nav.php';
}
else {
        include_once './movie_nav.php';
    }

?>

<?php


if (isset($_SESSION['superadmin'])) {
    if (isset($_GET['url'])) {
        include_once './'.$_GET['url'].'.php';
    }elseif (isset($_GET['post_id'])) {
        include_once './post.php';
    }elseif(isset($_GET['page'])){
        // include_once './home.php';
        include_once('./moviertx.php');
        // unset($_SESSION['search_data']);
    } else {
        include_once './dashboard.php';
    }   
    
}elseif (isset($_SESSION['admin'])) {
    if (isset($_GET['url'])) {
        if ($_GET['url'] == 'pc_games') {
        $_SESSION['search_game'] = "search_game";
    }
        include_once './'.$_GET['url'].'.php';
    } elseif (isset($_GET['post_delete'])) {
        $sql = 'DELETE FROM `movie_detailtb` WHERE `movie_detailtb`.`id` = "'.$_GET['post_delete'].'"';
       mysqli_query($conn, $sql);
   
    $sql = 'DELETE FROM `movie_linktb` WHERE `movie_linktb`.`id` = "'.$_GET['post_delete'].'"';
       mysqli_query($conn, $sql);
        // include_once './home.php';
        include_once('./moviertx.php');
        
    }elseif(isset($_GET['search_data'])){
        // include_once './home.php';
        include_once('./moviertx.php');
        // unset($_SESSION['search_data']);
    }elseif(isset($_GET['page'])){
        // include_once './home.php';
        include_once('./moviertx.php');
        // unset($_SESSION['search_data']);
    }else{
        include_once './post.php';
    }
} elseif (isset($_SESSION['row'])) {
    $row  = $_SESSION['row'];    
    include_once './post.php';
}
elseif (isset($_GET['url'])) {
    include_once './'.$_GET['url'].'.php';
}
elseif (isset($_GET['post_id'])) {
    
    include_once './new_details.php';
}
elseif(isset($_GET['search_game'])){
    include_once('./pc_games.php');
} else {
    // include_once './home.php';
    include_once('./moviertx.php');
}
?>

<?php
include_once './movie_footer.php';
include_once './footer.php'; 
?>