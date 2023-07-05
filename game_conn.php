<?php
session_start();

$conn = mysqli_connect('localhost', 'root', '', 'u577668149_movie_db'); 


if (isset($_POST['game_upload'])) {

    $name = $_POST['name'];
    $poster = $_POST['poster'];
    $cover = $_POST['cover'];
    $size = $_POST['size'];
    $year = $_POST['year'];
    $genre = $_POST['genre'];
    $torrent = $_POST['torrent'];
    $upload_id = $_SESSION['row'];
    $upload_date = date("d/m/Y");

}

echo $_SESSION['row'];


?>