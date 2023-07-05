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
    $genre = $_POST['genre'];
    $upload_id = $_SESSION['row'];
    $upload_date = date("d/m/Y");

    var_dump(
        $name,
        $poster,
        $cover,
        $torrent,
        $size,
        $year,
        $genre,
        $upload_id,
        $upload_date
    );

}




?>