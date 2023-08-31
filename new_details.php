<?php

$conn = mysqli_connect('localhost', 'root', '', 'u577668149_movie_db');
$sql = "SELECT * FROM `movie_detailtb` WHERE `id`='".$_GET['post_id']."'";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
var_dump($row);

?>