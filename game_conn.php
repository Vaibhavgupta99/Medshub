<?php
session_start();

$conn = mysqli_connect('localhost', 'root', '', 'u577668149_movie_db'); 


if (isset($_POST['game_upload'])) {

    $name = $_POST['name'];
    $poster = $_FILES["poster"]["name"];
    $cover = $_FILES["cover"]["name"];
    $torrent = $_FILES["torrent"]["name"];
    $size = $_POST['size'];
    $year = $_POST['year'];
    $genre = array();    
    $upload_id = $_SESSION['row'];
    $upload_date = date("d/m/Y");

    if (isset($_POST['1st_Person'])) {
        array_push($genre, $_POST['1st_Person']);
    }
    if (isset($_POST['3rd_Person'])) {
        array_push($genre, $_POST['3rd_Person']);
    }
    if (isset($_POST['Adventure'])) {
        array_push($genre, $_POST['Adventure']);
    }
    if (isset($_POST['Action'])) {
        array_push($genre, $_POST['Action']);
    }
    if (isset($_POST['Arcade'])) {
        array_push($genre, $_POST['Arcade']);
    }
    if (isset($_POST['Fighting'])) {
        array_push($genre, $_POST['Fighting']);
    }
    if (isset($_POST['Horror'])) {
        array_push($genre, $_POST['Horror']);
    }
    if (isset($_POST['Shooter'])) {
        array_push($genre, $_POST['Shooter']);
    }
    if (isset($_POST['Stealth'])) {
        array_push($genre, $_POST['Stealth']);
    }
    if (isset($_POST['Sport'])) {
        array_push($genre, $_POST['Sport']);
    }
    if (isset($_POST['Simulator'])) {
        array_push($genre, $_POST['Simulator']);
    }
    if (isset($_POST['Strategy'])) {
        array_push($genre, $_POST['Strategy']);
    }
    if (isset($_POST['Racing'])) {
        array_push($genre, $_POST['Racing']);
    }
    if (isset($_POST['RPG'])) {
        array_push($genre, $_POST['RPG']);
    }
    $genre = array_diff($genre, array(''));
    $genre = implode(", ", $genre);

   /*  var_dump(
        $name,
        $poster,
        $cover,
        $torrent,
        $size,
        $year,
        $genre,
        $upload_id,
        $upload_date
    ); */

    $sql = "INSERT INTO `game_tb`(`name`, `size`, `poster`, `cover`, `year`, `genre`, `torrent_link`, `upload_date`, `upload_id`) VALUES ('".$name."','".$size."','".$poster."','".$cover."','".$year."','".$genre."','".$torrent."','".$upload_date."','".$upload_id."')";

    mysqli_query($conn, $sql);

    

}

header('location:./');


?>